/**
 * Mesin swipe kartu JobConnect (T065, T066, T067, T068, T070).
 * Vanilla JavaScript + Pointer Events tanpa pustaka luar (Pasal VI & VII).
 * Mendukung efek tumpukan kartu, stempel overlay dinamis, dan modal perayaan Mutual Match.
 */
(function () {
    'use strict';

    const app = document.getElementById('jc-deck-app');
    if (!app) {
        return;
    }

    const cardsUrl = app.dataset.cardsUrl;
    const swipeUrl = app.dataset.swipeUrl;
    const defaultMatchUrl = app.dataset.matchUrl || '';
    const appBaseUrl = (app.dataset.applicationBaseUrl || '').replace(/\/+$/, '');

    const elLoading = document.getElementById('deck-loading');
    const elStageWrap = document.getElementById('deck-stage-wrap');
    const elStage = document.getElementById('deck-stage');
    const elStackMid = document.getElementById('stack-layer-mid');
    const elStackBack = document.getElementById('stack-layer-back');
    const elEmpty = document.getElementById('deck-empty-state');
    const elFeedback = document.getElementById('deck-feedback');
    const elMatchBanner = document.getElementById('deck-match-banner');
    const elMatchText = document.getElementById('deck-match-text');
    const elCounter = document.getElementById('deck-counter');

    const elCard = document.getElementById('swipe-card');
    const elStampLike = document.getElementById('stamp-like');
    const elStampPass = document.getElementById('stamp-pass');
    const btnPass = document.getElementById('btn-pass');
    const btnLike = document.getElementById('btn-like');

    const elAvatar = document.getElementById('card-avatar');
    const elAvatarFallback = document.getElementById('card-avatar-fallback');
    const elCategory = document.getElementById('card-category');
    const elTitle = document.getElementById('card-title');
    const elSubtitle = document.getElementById('card-subtitle');
    const elScoreBadge = document.getElementById('card-score-badge');
    const elScoreVal = document.getElementById('card-score-val');
    const elLocation = document.getElementById('card-location');
    const elMode = document.getElementById('card-mode');
    const elSalary = document.getElementById('card-salary');
    const elDescription = document.getElementById('card-description');
    const elSkillsWrap = document.getElementById('card-skills-wrap');
    const elReasons = document.getElementById('card-reasons');

    const modalEl = document.getElementById('scoreBreakdownModal');
    const modalSubtitle = document.getElementById('modal-card-subtitle');
    const modalScoreVal = document.getElementById('modal-score-val');
    const modalDesc = document.getElementById('modal-description');
    const modalBody = document.getElementById('modal-breakdown-body');

    const matchModalEl = document.getElementById('matchCelebrationModal');
    const matchModalTitle = document.getElementById('match-modal-title');
    const matchModalSubtitle = document.getElementById('match-modal-subtitle');
    const matchModalScore = document.getElementById('match-modal-score');
    const matchModalMessage = document.getElementById('match-modal-message');
    const matchModalAppLink = document.getElementById('match-modal-application-link');
    const matchModalListLink = document.getElementById('match-modal-list-link');

    let queue = [];
    let isSubmitting = false;
    let isFetching = false;
    let hasMore = true;

    let pointerActive = false;
    let activePointerId = null;
    let startX = 0;
    let currentDx = 0;

    function getCsrfMeta() {
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const headerMeta = document.querySelector('meta[name="csrf-header"]');
        return {
            token: tokenMeta ? tokenMeta.getAttribute('content') || '' : '',
            header: headerMeta ? headerMeta.getAttribute('content') || 'X-CSRF-TOKEN' : 'X-CSRF-TOKEN',
        };
    }

    function updateCsrfToken(newToken) {
        if (!newToken) {
            return;
        }
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        if (tokenMeta) {
            tokenMeta.setAttribute('content', newToken);
        }
        document.querySelectorAll('input[type="hidden"][name^="csrf"]').forEach(function (inp) {
            inp.value = newToken;
        });
    }

    function getInitials(text) {
        const cleaned = String(text || '').trim();
        if (!cleaned) {
            return 'JC';
        }
        const words = cleaned.split(/\s+/).filter(Boolean);
        if (words.length >= 2) {
            return (words[0].charAt(0) + words[1].charAt(0)).toUpperCase();
        }
        return cleaned.slice(0, 2).toUpperCase();
    }

    function showError(message) {
        elFeedback.textContent = message;
        elFeedback.classList.remove('d-none');
    }

    function clearError() {
        elFeedback.textContent = '';
        elFeedback.classList.add('d-none');
    }

    function showMatchNotice(message, score) {
        elMatchText.textContent = message + (typeof score === 'number' ? ' (Skor kecocokan: ' + score + '/100)' : '');
        elMatchBanner.classList.remove('d-none');
    }

    function showMatchCelebrationModal(card, data) {
        if (!matchModalEl) {
            return;
        }

        const score = typeof data.match_score === 'number'
            ? data.match_score
            : Number(card && card.skor ? card.skor : 0);

        if (matchModalTitle) {
            matchModalTitle.textContent = (card && card.title) ? card.title : 'Lowongan / Kandidat Match';
        }
        if (matchModalSubtitle) {
            matchModalSubtitle.textContent = (card && card.subtitle) ? card.subtitle : '';
        }
        if (matchModalScore) {
            matchModalScore.textContent = String(score);
        }
        if (matchModalMessage) {
            matchModalMessage.textContent = data.message || 'Kedua pihak sama-sama tertarik dan lamaran otomatis tercatat.';
        }
        if (matchModalListLink) {
            matchModalListLink.href = data.match_list_url || defaultMatchUrl || '#';
        }
        if (matchModalAppLink) {
            if (data.application_id && appBaseUrl) {
                matchModalAppLink.href = appBaseUrl + '/' + encodeURIComponent(String(data.application_id));
            } else if (appBaseUrl) {
                matchModalAppLink.href = appBaseUrl;
            }
        }

        if (window.bootstrap && typeof window.bootstrap.Modal === 'function') {
            window.bootstrap.Modal.getOrCreateInstance(matchModalEl).show();
        }
    }

    function updateStackDepth() {
        if (elStackMid) {
            elStackMid.classList.toggle('d-none', queue.length < 2);
        }
        if (elStackBack) {
            elStackBack.classList.toggle('d-none', queue.length < 3);
        }
    }

    function resetCardPosition(animate) {
        if (animate) {
            elCard.classList.add('is-animating');
        } else {
            elCard.classList.remove('is-animating');
        }
        elCard.classList.remove('is-tilting-like', 'is-tilting-pass', 'is-dragging');
        if (elStage) {
            elStage.classList.remove('is-dragging-card');
        }
        elCard.style.transform = 'translateX(0px) rotate(0deg)';
        elCard.style.opacity = '1';
        elStampLike.style.opacity = '0';
        elStampPass.style.opacity = '0';
        currentDx = 0;
    }

    function setButtonsDisabled(disabled) {
        btnPass.disabled = disabled;
        btnLike.disabled = disabled;
    }

    function applyWorkModeBadgeStyle(modeLabel) {
        if (!elMode) {
            return;
        }
        const lower = String(modeLabel || '').toLowerCase();
        elMode.classList.remove('bg-primary', 'bg-success', 'bg-info', 'bg-secondary');
        if (lower.includes('wfh') || lower.includes('jarak jauh')) {
            elMode.classList.add('bg-success');
        } else if (lower.includes('hybrid') || lower.includes('hibrida')) {
            elMode.classList.add('bg-primary');
        } else if (lower.includes('wfo') || lower.includes('kantor')) {
            elMode.classList.add('bg-info');
        } else {
            elMode.classList.add('bg-secondary');
        }
    }

    function renderCurrentCard() {
        elLoading.classList.add('d-none');

        if (queue.length === 0) {
            elStageWrap.classList.add('d-none');
            elEmpty.classList.remove('d-none');
            return;
        }

        elEmpty.classList.add('d-none');
        elStageWrap.classList.remove('d-none');

        const card = queue[0];
        resetCardPosition(false);
        updateStackDepth();

        elCounter.textContent = 'Tersedia ' + queue.length + (hasMore ? '+' : '') + ' kartu di antrean';
        elCategory.textContent = card.category_name || '';
        elTitle.textContent = card.title || '';
        elSubtitle.textContent = card.subtitle || '';
        elLocation.textContent = card.location || '';
        elMode.textContent = card.work_mode_label || '';
        applyWorkModeBadgeStyle(card.work_mode_label);
        elSalary.textContent = card.salary_label || '';
        elDescription.textContent = card.description || '';

        if (card.avatar_url) {
            elAvatar.src = card.avatar_url;
            elAvatar.alt = card.subtitle || card.title || 'Avatar';
            elAvatar.classList.remove('d-none');
            if (elAvatarFallback) {
                elAvatarFallback.classList.add('d-none');
            }
        } else {
            elAvatar.src = '';
            elAvatar.classList.add('d-none');
            if (elAvatarFallback) {
                elAvatarFallback.textContent = getInitials(card.subtitle || card.title);
                elAvatarFallback.classList.remove('d-none');
            }
        }

        const score = Number(card.skor || 0);
        elScoreVal.textContent = String(score);
        elScoreBadge.classList.remove('jc-score-high', 'jc-score-mid', 'jc-score-low');
        if (score >= 75) {
            elScoreBadge.classList.add('jc-score-high');
        } else if (score >= 50) {
            elScoreBadge.classList.add('jc-score-mid');
        } else {
            elScoreBadge.classList.add('jc-score-low');
        }

        // Render keterampilan
        elSkillsWrap.textContent = '';
        const skills = Array.isArray(card.skills) ? card.skills : [];
        if (skills.length === 0) {
            const note = document.createElement('span');
            note.className = 'text-muted small';
            note.textContent = 'Tidak ada keterampilan khusus yang dicantumkan.';
            elSkillsWrap.appendChild(note);
        } else {
            skills.slice(0, 8).forEach(function (skillName) {
                const pill = document.createElement('span');
                pill.className = 'jc-skill-pill';
                pill.textContent = skillName;
                elSkillsWrap.appendChild(pill);
            });
        }

        // Render minimal 3 alasan utama di muka kartu (SP-04)
        elReasons.textContent = '';
        const reasons = Array.isArray(card.alasan_utama) && card.alasan_utama.length > 0
            ? card.alasan_utama
            : (Array.isArray(card.rincian) ? card.rincian.slice(0, 3) : []);

        reasons.forEach(function (item) {
            const box = document.createElement('div');
            box.className = 'jc-reason-item';

            const head = document.createElement('div');
            head.className = 'd-flex justify-content-between align-items-center fw-semibold mb-1';

            const dimSpan = document.createElement('span');
            dimSpan.textContent = item.dimensi || '';

            const ptsSpan = document.createElement('span');
            ptsSpan.className = 'text-primary';
            ptsSpan.textContent = item.diperoleh + ' / ' + item.maksimum;

            head.appendChild(dimSpan);
            head.appendChild(ptsSpan);

            const reasonText = document.createElement('div');
            reasonText.className = 'text-muted';
            reasonText.textContent = item.alasan || '';

            box.appendChild(head);
            box.appendChild(reasonText);
            elReasons.appendChild(box);
        });

        populateBreakdownModal(card);
    }

    function populateBreakdownModal(card) {
        modalSubtitle.textContent = (card.title || '') + (card.subtitle ? ' — ' + card.subtitle : '');
        modalScoreVal.textContent = String(card.skor || 0);
        modalDesc.textContent = card.description || '';
        modalBody.textContent = '';

        const rincian = Array.isArray(card.rincian) ? card.rincian : [];
        rincian.forEach(function (item) {
            const tr = document.createElement('tr');

            const tdDim = document.createElement('td');
            tdDim.className = 'fw-semibold text-nowrap';
            tdDim.textContent = item.dimensi || '';

            const tdPts = document.createElement('td');
            tdPts.className = 'text-center text-nowrap fw-semibold';
            tdPts.textContent = item.diperoleh + ' / ' + item.maksimum;

            const tdReason = document.createElement('td');
            tdReason.className = 'small';
            tdReason.textContent = item.alasan || '';

            tr.appendChild(tdDim);
            tr.appendChild(tdPts);
            tr.appendChild(tdReason);
            modalBody.appendChild(tr);
        });
    }

    async function fetchCards(isPrefetch) {
        if (isFetching || !cardsUrl) {
            return;
        }
        isFetching = true;

        try {
            const excludeIds = queue.map(function (c) { return c.target_id; }).filter(Boolean);
            const sep = cardsUrl.includes('?') ? '&' : '?';
            const url = excludeIds.length > 0
                ? cardsUrl + sep + 'exclude=' + encodeURIComponent(excludeIds.join(','))
                : cardsUrl;

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Gagal memuat deck (HTTP ' + response.status + ').');
            }

            const data = await response.json();
            const incoming = Array.isArray(data.cards) ? data.cards : [];

            const existingIds = new Set(queue.map(function (c) { return Number(c.target_id); }));
            incoming.forEach(function (card) {
                if (!existingIds.has(Number(card.target_id))) {
                    queue.push(card);
                    existingIds.add(Number(card.target_id));
                }
            });

            if (incoming.length < 20) {
                hasMore = false;
            }

            if (!isPrefetch || elStageWrap.classList.contains('d-none')) {
                renderCurrentCard();
            } else {
                updateStackDepth();
                elCounter.textContent = 'Tersedia ' + queue.length + (hasMore ? '+' : '') + ' kartu di antrean';
            }
        } catch (err) {
            if (!isPrefetch) {
                elLoading.classList.add('d-none');
                showError('Gagal memuat daftar kartu deck. Periksa koneksi lokal Anda lalu muat ulang halaman.');
            }
        } finally {
            isFetching = false;
        }
    }

    /**
     * Satu jalur kirim keputusan untuk geser, tombol, dan papan ketik (Pasal VII & SP-20).
     */
    async function kirimSwipe(arah) {
        if (isSubmitting || queue.length === 0) {
            return;
        }
        if (arah !== 'right' && arah !== 'left') {
            return;
        }

        clearError();
        isSubmitting = true;
        setButtonsDisabled(true);

        const activeCard = queue[0];
        const cardWidth = elCard.getBoundingClientRect().width || 360;
        const flyX = arah === 'right' ? cardWidth * 1.35 : -cardWidth * 1.35;
        const flyRot = arah === 'right' ? 18 : -18;

        elCard.classList.add('is-animating');
        elCard.classList.toggle('is-tilting-like', arah === 'right');
        elCard.classList.toggle('is-tilting-pass', arah === 'left');
        elCard.style.transform = 'translateX(' + flyX + 'px) rotate(' + flyRot + 'deg)';
        elCard.style.opacity = '0.2';
        elStampLike.style.opacity = arah === 'right' ? '1' : '0';
        elStampPass.style.opacity = arah === 'left' ? '1' : '0';

        const csrf = getCsrfMeta();

        try {
            const headers = {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            };
            if (csrf.token) {
                headers[csrf.header] = csrf.token;
            }

            const response = await fetch(swipeUrl, {
                method: 'POST',
                headers: headers,
                credentials: 'same-origin',
                body: JSON.stringify({
                    target_id: activeCard.target_id,
                    direction: arah,
                }),
            });

            let data = null;
            try {
                data = await response.json();
            } catch (_) {
                data = null;
            }

            if (data && data.csrf_token) {
                updateCsrfToken(data.csrf_token);
            }

            if (!response.ok || !data || data.ok !== true) {
                const msg = (data && data.message)
                    ? data.message
                    : 'Aksi swipe gagal diproses oleh server (HTTP ' + response.status + '). Kartu dikembalikan ke posisi semula.';
                throw new Error(msg);
            }

            if (data.matched) {
                showMatchNotice(data.message || 'Terjadi Match dua arah!', data.match_score);
                showMatchCelebrationModal(activeCard, data);
            }

            // Buang kartu yang selesai dan tampilkan kartu berikutnya
            queue.shift();
            renderCurrentCard();

            // Ambil ulang di latar belakang saat sisa kartu tinggal 5 (plan.md 6.1)
            if (queue.length <= 5 && hasMore) {
                fetchCards(true);
            }
        } catch (err) {
            // SP-20 / Pasal VII.3: kegagalan permintaan mengembalikan kartu ke posisi semula + tampilkan pesan
            resetCardPosition(true);
            showError(err && err.message ? err.message : 'Koneksi terganggu. Aksi swipe gagal disimpan dan kartu dikembalikan.');
        } finally {
            isSubmitting = false;
            setButtonsDisabled(false);
        }
    }

    // Jalur 1: Pointer Events (tetikus & sentuh dalam satu jalur kode — Pasal VII.2)
    elCard.addEventListener('pointerdown', function (e) {
        if (isSubmitting || queue.length === 0) {
            return;
        }
        if (e.button !== 0 && e.pointerType === 'mouse') {
            return;
        }
        if (e.target.closest('button, a')) {
            return;
        }

        pointerActive = true;
        activePointerId = e.pointerId;
        startX = e.clientX;
        currentDx = 0;

        elCard.classList.remove('is-animating');
        elCard.classList.add('is-dragging');
        if (elStage) {
            elStage.classList.add('is-dragging-card');
        }
        if (typeof elCard.setPointerCapture === 'function') {
            elCard.setPointerCapture(e.pointerId);
        }
    });

    elCard.addEventListener('pointermove', function (e) {
        if (!pointerActive || e.pointerId !== activePointerId) {
            return;
        }

        currentDx = e.clientX - startX;
        const cardWidth = elCard.getBoundingClientRect().width || 360;
        const threshold = cardWidth * 0.35;
        const ratio = Math.min(1, Math.abs(currentDx) / threshold);

        elCard.style.transform = 'translateX(' + currentDx + 'px) rotate(' + (currentDx / 18) + 'deg)';
        if (currentDx > 0) {
            elStampLike.style.opacity = String(ratio);
            elStampPass.style.opacity = '0';
            elCard.classList.toggle('is-tilting-like', currentDx > 16);
            elCard.classList.remove('is-tilting-pass');
        } else if (currentDx < 0) {
            elStampPass.style.opacity = String(ratio);
            elStampLike.style.opacity = '0';
            elCard.classList.toggle('is-tilting-pass', currentDx < -16);
            elCard.classList.remove('is-tilting-like');
        } else {
            elStampLike.style.opacity = '0';
            elStampPass.style.opacity = '0';
            elCard.classList.remove('is-tilting-like', 'is-tilting-pass');
        }
    });

    function finishPointer(e) {
        if (!pointerActive || e.pointerId !== activePointerId) {
            return;
        }

        pointerActive = false;
        activePointerId = null;
        elCard.classList.remove('is-dragging');
        if (elStage) {
            elStage.classList.remove('is-dragging-card');
        }

        const cardWidth = elCard.getBoundingClientRect().width || 360;
        const threshold = cardWidth * 0.35;

        if (Math.abs(currentDx) > threshold) {
            kirimSwipe(currentDx > 0 ? 'right' : 'left');
        } else {
            resetCardPosition(true);
        }
    }

    elCard.addEventListener('pointerup', finishPointer);
    elCard.addEventListener('pointercancel', finishPointer);

    // Jalur 2: Tombol Suka dan Lewati (T066, NFR-003, NFR-004)
    btnPass.addEventListener('click', function () {
        kirimSwipe('left');
    });

    btnLike.addEventListener('click', function () {
        kirimSwipe('right');
    });

    // Jalur 3: Papan ketik Panah Kiri & Panah Kanan (T067, Pasal VII.1)
    document.addEventListener('keydown', function (e) {
        if (isSubmitting || queue.length === 0) {
            return;
        }
        if ((modalEl && modalEl.classList.contains('show')) || (matchModalEl && matchModalEl.classList.contains('show'))) {
            return;
        }
        const tag = (document.activeElement && document.activeElement.tagName) ? document.activeElement.tagName.toLowerCase() : '';
        if (tag === 'input' || tag === 'textarea' || tag === 'select') {
            return;
        }

        if (e.key === 'ArrowRight') {
            e.preventDefault();
            kirimSwipe('right');
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            kirimSwipe('left');
        }
    });

    // Mulai muat deck pertama kali
    fetchCards(false);
})();

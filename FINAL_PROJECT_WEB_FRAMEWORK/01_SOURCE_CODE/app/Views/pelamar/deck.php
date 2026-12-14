<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="text-center mb-4">
    <span class="badge bg-primary mb-2 px-3 py-2">Swipe &amp; Cocokkan Kebiasaan Kerja</span>
    <h1 class="jc-page-title">Deck Lowongan untuk Anda</h1>
    <p class="jc-page-subtitle">Geser kanan atau tekan <strong>Suka</strong> bila ritme kerjanya cocok; geser kiri untuk melewati.</p>
</div>

<?= view('components/swipe_deck', [
    'actorRole'     => $actorRole,
    'cardsEndpoint' => $cardsEndpoint,
    'swipeEndpoint' => $swipeEndpoint,
    'matchListUrl'  => $matchListUrl,
]) ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/swipe.js') ?>"></script>
<?= $this->endSection() ?>

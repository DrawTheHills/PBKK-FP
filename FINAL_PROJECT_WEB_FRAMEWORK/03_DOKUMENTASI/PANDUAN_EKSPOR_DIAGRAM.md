# Panduan Ekspor Diagram Mermaid (`.mmd`) ke PNG

Seluruh sumber diagram sistem telah ditulis dalam format Mermaid (`.mmd`):
1. `03_DOKUMENTASI/UseCase.mmd` → ekspor menjadi `03_DOKUMENTASI/UseCase.png`
2. `03_DOKUMENTASI/ActivityDiagram.mmd` → ekspor menjadi `03_DOKUMENTASI/ActivityDiagram.png`
3. `02_DATABASE/ERD.mmd` → ekspor menjadi `02_DATABASE/ERD.png`

## Cara 1 — Mermaid CLI (`mmdc`, Direkomendasikan untuk Resolusi Tinggi)

Pastikan Node.js terpasang, lalu jalankan dari dalam folder `FINAL_PROJECT_WEB_FRAMEWORK/`:

```powershell
npx -y @mermaid-js/mermaid-cli -i 03_DOKUMENTASI/UseCase.mmd -o 03_DOKUMENTASI/UseCase.png -b white -s 2
npx -y @mermaid-js/mermaid-cli -i 03_DOKUMENTASI/ActivityDiagram.mmd -o 03_DOKUMENTASI/ActivityDiagram.png -b white -s 2
npx -y @mermaid-js/mermaid-cli -i 02_DATABASE/ERD.mmd -o 02_DATABASE/ERD.png -b white -s 2
```

## Cara 2 — VS Code Extension (Offline)

1. Pasang ekstensi **Markdown Preview Mermaid Support** atau **Mermaid Editor** di VS Code.
2. Buka masing-masing berkas `.mmd`, klik tombol **Preview**, lalu pilih **Export PNG**.

## Cara 3 — Mermaid Live Editor (Browser)

1. Buka `https://mermaid.live`.
2. Salin seluruh isi berkas `.mmd` ke panel editor.
3. Klik **Actions → PNG** dan simpan sesuai nama berkas target di atas.

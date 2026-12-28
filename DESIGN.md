# DESIGN.md: Kucira

Panduan arah desain, sistem warna, tipografi, ritme tata letak, dan prinsip copywriting untuk **Kucira** (`kucira.edukasikodenusantara.biz.id`), platform manajemen dan kasir laundry cloud untuk UMKM Indonesia.

## 1. Identitas & Arah Desain

- **Produk:** Kucira (aplikasi web kasir laundry cloud, cetak struk thermal 58mm/80mm, kirim nota WhatsApp, potong stok bahan baku/HPP otomatis, dan laporan laba rugi).
- **Audiens:** Pemilik outlet laundry kiloan/satuan dan staf kasir di Indonesia yang membutuhkan antarmuka jelas, cepat dipahami, dan nyaman dibuka dari HP maupun desktop kasir.
- **Karakter Visual:** Hangat seperti kain linen bersih, tegas seperti tinta nota thermal, profesional namun membumi untuk bisnis operasional harian. Bukan template SaaS biru-ungu atau tampilan dashboard generik.
- **Nada Bahasa (Copywriting):** Langsung, spesifik, faktual, dan manusiawi. Hindari jargon marketing kosong, hindari angka/testimoni fiktif, dan jangan gunakan tanda em dash (`—`).
- **Dials:** `ENERGY 2 / RHYTHM 3 / MOTION 1`
  - **ENERGY 2 (Balanced):** Percaya diri dan hangat, tidak terlalu sepi namun tidak berisik atau penuh glow.
  - **RHYTHM 3 (Varied):** Komposisi antar-bagian berubah secara sadar (hero asimetris, split editorial dengan kolom kiri sticky, pita linen interaktif bertab, perbandingan paket harga transparan, FAQ akordeon native, footer dua kolom ringkas).
  - **MOTION 1 (Calm):** Tanpa animasi scroll berlebihan atau loop tanpa henti. Fokus pada transisi hover/active/focus yang responsif dan perubahan state interaktif (preview struk dan tab), serta patuh pada `prefers-reduced-motion: reduce`.

## 2. Sistem Warna & Token CSS (`:root`)

Palet dibatasi pada **2 warna inti** (Warm Linen sebagai kanvas netral hangat + Deep Teal sebagai identitas bersih/air) dan **1 aksen hangat** (Warm Amber untuk penekanan pilihan atau status penting).

```css
:root {
  /* Kanvas & Permukaan */
  --bg-canvas: #FAF8F4;
  --bg-surface: #FFFFFF;
  --bg-subtle: #F2EEE6;

  /* Garis & Batas */
  --border-subtle: #E2DDD2;
  --border-strong: #6B7A76;

  /* Teks */
  --text-primary: #16211F;
  --text-secondary: #475552;
  --text-muted: #52605D;

  /* Warna Merek (Deep Teal) */
  --brand-teal: #0F5257;
  --brand-teal-dark: #0A3B3F;
  --brand-teal-tint: #E6F2F2;

  /* Aksen Tunggal (Warm Amber) */
  --accent-amber: #B45309;
  --accent-amber-tint: #FEF3C7;
  --accent-amber-text: #92400E;

  /* Teks di atas Footer Gelap */
  --footer-text: #FAF8F4;
  --footer-muted: #D5E6E4;

  /* Tipografi */
  --font-display: 'Bricolage Grotesque', system-ui, -apple-system, sans-serif;
  --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, monospace;

  /* Radius (Hirarki disengaja, bukan semua pill) */
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 14px;
  --radius-pill: 9999px;

  /* Elevasi (Selektif, bukan semua kartu melayang) */
  --shadow-receipt: 0 12px 32px rgba(22, 33, 31, 0.08);
  --shadow-focus: 0 0 0 3px #B45309;

  /* Layout */
  --container-max: 1140px;
}
```

### Tabel Verifikasi Kontras (WCAG 2.x)

Seluruh pasangan di bawah telah dihitung dengan rumus luminansi relatif WCAG 2.x:

| Pasangan Warna | Rasio | Normal (4.5:1) | Besar / UI (3.0:1) |
| :--- | :---: | :---: | :---: |
| `#16211F` di atas `#FAF8F4` (teks utama) | 15.57:1 | PASS | PASS |
| `#16211F` di atas `#FFFFFF` (teks di kartu/struk) | 16.52:1 | PASS | PASS |
| `#475552` di atas `#FAF8F4` (teks sekunder) | 7.36:1 | PASS | PASS |
| `#52605D` di atas `#FAF8F4` (teks meta/muted) | 6.21:1 | PASS | PASS |
| `#FFFFFF` di atas `#0F5257` (CTA utama) | 8.88:1 | PASS | PASS |
| `#0F5257` di atas `#FAF8F4` (tautan/aksen teks) | 8.37:1 | PASS | PASS |
| `#0F5257` di atas `#E6F2F2` (highlight tint) | 7.76:1 | PASS | PASS |
| `#FFFFFF` di atas `#B45309` (tombol/aksen amber) | 5.02:1 | PASS | PASS |
| `#92400E` di atas `#FEF3C7` (label rekomendasi) | 6.37:1 | PASS | PASS |
| `#FAF8F4` di atas `#0A3B3F` (teks footer) | 11.58:1 | PASS | PASS |
| `#D5E6E4` di atas `#0A3B3F` (tautan footer) | 9.51:1 | PASS | PASS |
| `#6B7A76` di atas `#FAF8F4` (border kontrol aktif) | 4.24:1 | UI only | PASS |

## 3. Tipografi

- **Display (`Bricolage Grotesque`, 600–800):** Memberi karakter hangat dan editorial pada judul utama (`h1`, `h2`) tanpa jatuh ke pilihan default AI seperti Inter/Geist/Space Grotesk.
- **Body (`Plus Jakarta Sans`, 400–700):** Sangat nyaman dibaca untuk kalimat Bahasa Indonesia yang panjang, tabel harga, dan daftar fitur.
- **Monospace (`IBM Plex Mono`, 400–600):** Dipakai **khusus di dalam komponen preview struk thermal**, karena struk kasir asli menggunakan huruf fixed-width.
- **Skala Fluida:**
  - `h1`: `clamp(2rem, 4.2vw, 3.35rem)`, `line-height: 1.08`, `letter-spacing: -0.025em`
  - `h2`: `clamp(1.6rem, 2.8vw, 2.3rem)`, `line-height: 1.15`, `letter-spacing: -0.02em`
  - `body`: `clamp(0.95rem, 0.92rem + 0.15vw, 1.05rem)`, `line-height: 1.65`

## 4. Motif Identitas (Identity Motif)

**Tepi Kertas Struk Thermal (Perforated Receipt Edge & Dashed Rule):**
Preview struk di hero menggunakan tepi bawah bergerigi halus (`radial-gradient`) serta garis pemisah putus-putus (`1px dashed`) khas nota laundry cetak. Motif ini diulang secara lembut pada pembatas baris harga paket sehingga identitas produk langsung terasa sebagai perangkat kasir laundry bahkan tanpa logo.

## 5. Arsitektur Section (RHYTHM 3)

1. **Header Sticky Ringkas + Menu Mobile Aksesibel:** Wordmark teks `Kucira`, tautan `Fitur`, `Simulasi`, `Harga`, `Cek Status`, tombol `Masuk` dan `Coba Gratis 14 Hari`. Pada mobile, tombol berlabel `Menu` membuka drawer yang dapat ditutup dengan `Escape`.
2. **Hero Asimetris 2 Kolom:** Kiri berisi `h1` lugas, penjelasan fungsi nyata, CTA utama, dan daftar fakta ringkas. Kanan berisi **preview interaktif struk thermal Kucira** yang bisa mengganti jenis pesanan (`Kiloan 4.5 kg` / `Bed Cover + Express`) dan lebar kertas (`58mm` / `80mm`).
3. **Alur Operasional Harian (`#fitur`, Editorial Split):** Kolom kiri sticky menjelaskan masalah nyata di meja kasir laundry; kolom kanan menampilkan 4 baris fitur bernomor (`01` sampai `04`) dengan pemisah hairline tanpa kartu identik berbingkai ganda.
4. **Simulasi Interaktif (`#simulasi`, Pita Linen `#F2EEE6`):** Tab aksesibel (`role="tablist"`) untuk melihat alur pelacakan status cucian pelanggan dan ilustrasi rumus perhitungan laba bersih (`Pendapatan Lunas - Pengeluaran - HPP`).
5. **Paket Langganan (`#harga`):** Dinamis dari tabel `plans` database (dengan empty state jujur jika kosong). Paket `pro` diberi aksen garis atas Amber `#B45309` dan label teks `Pilihan untuk outlet berkembang` tanpa efek zoom `scale()`.
6. **FAQ Khusus Pemilik Laundry (`#faq`):** 4 elemen native `<details><summary>` berisi pertanyaan operasional nyata (printer thermal, tambah pelanggan oleh kasir & mode Pelanggan Umum, cek status pelanggan, dan pembayaran Midtrans).
7. **Footer Gelap Ringkas 2 Kolom (`#0A3B3F`):** Identitas + kontak WhatsApp Support (`085261722232`) dan email (`kucira@edukasikodenusantara.biz.id`) di kiri, tautan navigasi nyata di kanan.

## 6. Alasan Setiap Keputusan Desain (R-31)

- **Palet Warm Linen + Deep Teal + Amber:** Menghindari gradien biru-ungu generik SaaS sekaligus memunculkan kesan kain bersih, segar, dan dapat dipercaya oleh pemilik UMKM laundry.
- **Tanpa Eyebrow Pill di atas H1:** Judul utama sudah langsung menyebut manfaat kasir laundry, sehingga badge kecil di atasnya hanya menduplikasi informasi.
- **Preview Struk Interaktif di Hero (Bukan Foto Stok):** Calon pengguna langsung melihat contoh hasil kerja nyata Kucira (struk 58mm/80mm dan alur cek status) dan tidak bergantung pada foto Unsplash eksternal atau aset `OPTIMA` lama.
- **Tanpa Statistik & Testimoni Fiktif:** Seluruh klaim dibatasi pada fitur yang benar-benar ada di kode aplikasi agar jujur terhadap pengguna baru.
- **Tanpa Shadow pada Semua Kartu:** Elevasi (`--shadow-receipt`) hanya dipakai pada preview struk agar menjadi satu fokus utama di hero; section lain dipisahkan oleh whitespace dan hairline.
- **Radius Berjenjang:** Kontrol kecil (`6px`), tombol/input (`10px`), kartu utama (`14px`), dan badge status fungsional saja yang berbentuk pill (`9999px`).
- **Aksesibilitas & Performa:** `cursor: pointer` di layer dasar CSS, fokus keyboard `:focus-visible` amber 3px, target sentuh minimal `44px`, tidak memuat `sb-admin-2.min.css` maupun FontAwesome berat di landing page agar waktu muat cepat.

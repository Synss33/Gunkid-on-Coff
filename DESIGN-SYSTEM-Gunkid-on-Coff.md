# Gunkid on Coff — Design System

Dokumen ini adalah acuan visual utama website Gunkid on Coff. Implementasi frontend harus mengikuti token dan aturan di sini. Figma menjadi referensi awal; keputusan yang sudah dikoreksi di dokumen ini menjadi acuan implementasi.

> **Status referensi Figma:** struktur visual mengacu pada desain Figma yang diberikan pengguna. Nilai warna presisi belum diekstrak karena file Figma memerlukan akses render/API yang tersedia. Token awal di bawah bersifat implementasi dan harus dibandingkan dengan export Figma sebelum rilis visual.

## 1. Prinsip desain

- Hangat, lokal dan mudah dipercaya.
- Menggambarkan kopi, perbukitan dan perjalanan di Gunungkidul.
- Informasi rekomendasi lebih penting daripada dekorasi.
- Foto kedai dan lanskap menjadi aksen utama.
- Tampilan publik ramah; panel admin padat namun tetap jelas.
- Gunakan warna status untuk makna, bukan sekadar hiasan.

## 2. Color tokens

### Warna inti

| Token | Hex awal | Pemakaian |
|---|---|---|
| `coffee-950` | `#2B1D16` | Teks utama gelap, footer, kontras tinggi |
| `coffee-900` | `#3A261C` | Navbar gelap, heading alternatif |
| `coffee-700` | `#6B422A` | Tombol utama, link aktif |
| `coffee-500` | `#9A6745` | Aksen kopi, ikon, border aktif |
| `cream-50` | `#FFFDF8` | Latar utama |
| `cream-100` | `#F8F1E7` | Section alternatif, input |
| `cream-200` | `#EADCCB` | Border lembut, divider |
| `leaf-700` | `#315C45` | Aksen Gunungkidul, benefit, peta |
| `leaf-500` | `#5D8061` | Aksen sekunder, hover |
| `terracotta-600` | `#B85C3A` | CTA sekunder, highlight lokal |
| `terracotta-100` | `#F8E2D8` | Latar highlight |

### Warna semantik

| Token | Hex awal | Pemakaian |
|---|---|---|
| `text-primary` | `#2B1D16` | Teks utama |
| `text-secondary` | `#6D625A` | Teks pendukung |
| `text-muted` | `#8C8178` | Metadata, timestamp |
| `surface` | `#FFFDF8` | Kartu dan halaman |
| `surface-subtle` | `#F8F1E7` | Panel sekunder |
| `border` | `#E4D8CA` | Border default |
| `focus` | `#B85C3A` | Focus ring keyboard |
| `success` | `#2F6B4F` | Terverifikasi, berhasil |
| `success-surface` | `#E5F2E9` | Latar sukses |
| `warning` | `#9A6518` | Perkiraan, perhatian |
| `warning-surface` | `#FFF2D7` | Latar peringatan |
| `danger` | `#B53D32` | Error, ditolak |
| `danger-surface` | `#FBE7E5` | Latar error |
| `info` | `#356B8C` | Informasi |
| `info-surface` | `#E6F1F7` | Latar informasi |

### Aturan kontras

- Teks biasa harus mencapai kontras WCAG AA minimal 4.5:1.
- Teks besar harus mencapai minimal 3:1.
- Jangan memakai `cream-200`, `coffee-500` atau `leaf-500` sebagai teks kecil di atas latar terang tanpa pemeriksaan kontras.
- `coffee-700`, `coffee-900`, `coffee-950` menjadi pilihan teks pada latar cream.
- `cream-50` atau putih hanya digunakan sebagai teks pada latar gelap yang telah diuji.
- Jika warna Figma gagal kontras, gunakan token koreksi di dokumen ini dan catat perbedaannya pada bagian perubahan.

## 3. Typography

### Font

- Display/heading: `Fraunces`, fallback `Georgia`, serif.
- Body/UI: `Plus Jakarta Sans`, fallback `Inter`, `ui-sans-serif`, sans-serif.
- Angka skor dan harga: body font dengan weight 700; jangan gunakan font dekoratif untuk angka.

Jika font eksternal tidak tersedia, layout tidak boleh bergantung pada metrik font tertentu.

### Scale

| Token | Ukuran | Line height | Pemakaian |
|---|---:|---:|---|
| `display` | `clamp(2.5rem, 6vw, 5.5rem)` | `0.98` | Hero utama |
| `h1` | `clamp(2rem, 4vw, 3.75rem)` | `1.05` | Judul halaman |
| `h2` | `clamp(1.5rem, 3vw, 2.5rem)` | `1.1` | Section |
| `h3` | `1.25rem` | `1.25` | Card dan panel |
| `body-lg` | `1.125rem` | `1.6` | Intro |
| `body` | `1rem` | `1.55` | Isi utama |
| `small` | `0.875rem` | `1.4` | Metadata |
| `caption` | `0.75rem` | `1.35` | Label tambahan |

Batasi panjang baris isi sekitar 75–80 karakter. Heading boleh lebih pendek dan tegas.

## 4. Layout dan spacing

Gunakan skala spacing berbasis 4px:

```text
space-1: 4px
space-2: 8px
space-3: 12px
space-4: 16px
space-5: 20px
space-6: 24px
space-8: 32px
space-10: 40px
space-12: 48px
space-16: 64px
space-20: 80px
space-24: 96px
```

- Container maksimum: `1200px`.
- Padding horizontal desktop: `32px`.
- Padding horizontal mobile: `20px`.
- Section publik: `64px`–`112px` vertikal.
- Jarak antar field form: `16px`.
- Jarak antar kartu: `20px`–`24px`.
- Hindari layout tiga kolom yang selalu sama; gunakan komposisi berdasarkan prioritas konten.

## 5. Radius dan elevation

| Token | Nilai | Pemakaian |
|---|---:|---|
| `radius-sm` | `8px` | Input, badge kecil |
| `radius-md` | `12px` | Button, card kecil |
| `radius-lg` | `20px` | Card utama, panel |
| `radius-xl` | `28px` | Hero, panel fitur |
| `radius-pill` | `999px` | Badge, filter, chip |

Gunakan shadow ringan. Kartu tidak boleh terlihat seperti floating panel berlebihan:

```css
--shadow-card: 0 8px 24px rgb(43 29 22 / 0.08);
--shadow-float: 0 16px 40px rgb(43 29 22 / 0.12);
```

## 6. Komponen inti

### Button

- Primary: `coffee-900` atau `coffee-700` dengan teks cream.
- Secondary: cream dengan border coffee/cream.
- Accent: `terracotta-600` untuk CTA kontekstual.
- Destructive: `danger` hanya untuk aksi berisiko.
- Tinggi minimum: `44px`.
- Label harus menjelaskan aksi: `Cari rekomendasi`, `Gunakan lokasi saya`, `Simpan verifikasi`.
- Sediakan hover, active, focus-visible, disabled dan loading.

### Card kedai

Minimal memuat:

- Foto/fallback.
- Nama kedai.
- Kapanewon atau alamat ringkas.
- Rating dan jumlah ulasan bila tersedia.
- Harga bila terverifikasi.
- Jarak pada hasil rekomendasi.
- Badge status bila belum terverifikasi.
- CTA detail.

### Status data

| Status internal | Label UI | Gaya |
|---|---|---|
| `pending` | Perlu diperiksa | Warning |
| `verified` | Terverifikasi | Success |
| `rejected` | Tidak digunakan | Danger |

Jangan menyembunyikan status verifikasi pada detail kedai.

### Form prioritas

- Tampilkan lima kriteria sebagai daftar bernomor.
- Sediakan tombol naik/turun minimal 44px.
- Drag-and-drop harus memiliki alternatif keyboard.
- Tampilkan urutan aktif dan tombol `Kembalikan urutan default`.
- Beri feedback ketika urutan berubah.

### Hasil rekomendasi

- Peringkat dan nama kedai harus paling mudah dipindai.
- Skor tampil maksimal empat desimal pada ringkasan.
- Jarak, harga dan rating menjadi metadata pendukung.
- Panel perhitungan dapat dibuka tanpa menghilangkan ringkasan.
- Tampilkan alasan berdasarkan kontribusi kriteria, bukan teks generik.

## 7. Responsive behavior

| Viewport | Aturan |
|---|---|
| Mobile `<640px` | Satu kolom, peta/list dapat ditukar, CTA full-width bila perlu |
| Tablet `640px–1023px` | Dua kolom fleksibel, filter dapat menjadi drawer |
| Desktop `>=1024px` | Daftar dan peta berdampingan, admin memakai tabel/panel |

Tidak boleh ada overflow horizontal. Tabel admin harus memiliki strategi mobile: scroll terkontrol atau tampilan kartu.

## 8. Motion

- Motion memperjelas perubahan state, bukan sekadar dekorasi.
- Durasi kecil: `150ms`–`200ms`.
- Durasi section: maksimal sekitar `500ms`.
- Hormati `prefers-reduced-motion: reduce` dengan mematikan transform dan parallax.
- Jangan menganimasikan perubahan layout yang membuat hasil rekomendasi sulit dibaca.

## 9. Mapping implementasi

Gunakan token ini dalam `resources/css` atau konfigurasi Tailwind. Jangan menyebarkan nilai hex mentah ke banyak file. Jika token belum tersedia, tambahkan di sini terlebih dahulu.

Contoh CSS:

```css
:root {
    --color-coffee-950: #2b1d16;
    --color-coffee-900: #3a261c;
    --color-coffee-700: #6b422a;
    --color-cream-50: #fffdf8;
    --color-cream-100: #f8f1e7;
    --color-leaf-700: #315c45;
    --color-terracotta-600: #b85c3a;
    --color-border: #e4d8ca;
    --color-focus: #b85c3a;
}
```

## 10. Perubahan dari Figma

Catat koreksi visual di sini agar keputusan dapat ditelusuri:

| Tanggal | Bagian | Figma | Keputusan implementasi | Alasan |
|---|---|---|---|---|
| 17 Desember 2026 | Beranda / hero | — | Hero memakai foto lanskap perbukitan dengan overlay coffee-950 dan aksen leaf/terracotta; konten tetap berada dalam komposisi satu layar responsif | Memperkuat nuansa alam tanpa mengklaim foto generik sebagai lokasi Gunungkidul, sekaligus menjaga kontras, keterbacaan, dan hierarki CTA |
| 17 Desember 2026 | Detail kedai / menu | — | Menu rekomendasi ditampilkan sebagai kartu berisi nama, kategori, status verifikasi, dan catatan harga yang dapat berubah | Memudahkan pengunjung menemukan pilihan menu tanpa menyajikan harga rekomendasi sebagai angka pasti ketika sumber hanya memuat kisaran atau nama menu |

## 11. Checklist sebelum rilis

- [ ] Warna final sudah dibandingkan dengan export Figma.
- [ ] Kontras teks dan kontrol memenuhi WCAG AA.
- [ ] Semua tombol penting memiliki focus-visible.
- [ ] Tampilan mobile, tablet dan desktop diperiksa.
- [ ] Tidak ada overflow horizontal.
- [ ] Loading, empty, error dan disabled state tersedia.
- [ ] Status data terlihat pada kartu dan detail.
- [ ] Peta gagal tidak memblokir daftar dan hasil.
- [ ] `prefers-reduced-motion` berfungsi.
- [ ] Tidak ada API key atau data sensitif di frontend.

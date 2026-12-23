---
name: Gunkid Frontend Design
description: Membuat dan meninjau frontend website Gunkid on Coff berdasarkan referensi Figma dengan Laravel Blade, Tailwind CSS, JavaScript, Leaflet, responsive design dan aksesibilitas.
---

# Gunkid Frontend Design

Gunakan skill ini untuk semua pekerjaan UI/UX website Gunkid on Coff. Fokus pada implementasi website rekomendasi coffee shop, bukan fitur pengolahan skripsi.

## Acuan wajib project

Sebelum merancang atau mengubah frontend, baca `DESIGN-SYSTEM-Gunkid-on-Coff.md` di root project. File tersebut adalah sumber kebenaran token warna, typography, spacing, komponen, responsive behavior dan keputusan koreksi dari Figma. Jangan menyebarkan keputusan visual baru tanpa memperbarui file tersebut.

## Tujuan produk

Website membantu pengunjung menemukan coffee shop di Kabupaten Gunungkidul berdasarkan lokasi, radius dan prioritas pribadi. Pengunjung tidak membutuhkan akun. Admin mengelola, memverifikasi dan menerbitkan data kedai.

## Sumber desain

Gunakan file atau screenshot Figma yang tersedia sebagai acuan utama untuk:

- Struktur halaman.
- Hierarki visual.
- Warna, typography, spacing dan radius.
- Bentuk navigasi, kartu, tombol, filter dan form.
- State normal, hover, focus, loading, empty, error dan disabled.

Jika desain Figma tidak dapat diakses, jangan mengarang detail yang bertentangan. Pertahankan identitas visual yang telah ditetapkan dalam dokumen proyek: kopi, perbukitan Gunungkidul, krem, hijau, cokelat dan terakota.

Jika nilai Figma berbeda dari design system, bandingkan kontras, keterbacaan, konsistensi dan responsive behavior. Gunakan keputusan design system sebagai acuan implementasi. Catat setiap perubahan pada tabel `Perubahan dari Figma` di `DESIGN-SYSTEM-Gunkid-on-Coff.md`.

## Stack wajib

- Laravel Blade.
- Tailwind CSS.
- JavaScript/Vite bawaan Laravel.
- Leaflet untuk peta.
- Browser Geolocation API untuk lokasi perangkat.
- Google Places hanya melalui backend; jangan menaruh API key di frontend.

Jangan mengganti stack menjadi React, Vue atau Next.js tanpa permintaan eksplisit.

## Halaman utama

Implementasikan secara konsisten:

1. Beranda: identitas Gunkid on Coff, hero, pencarian singkat dan CTA rekomendasi.
2. Jelajah: pencarian, filter kapanewon/harga/fasilitas, kartu kedai dan peta.
3. Form rekomendasi: lokasi GPS atau pin manual, radius, urutan C1–C5 dan validasi.
4. Hasil rekomendasi: peringkat SAW, skor, jarak, harga, rating, alasan dan rincian perhitungan.
5. Detail kedai: foto, alamat, menu, jam buka, fasilitas, peta, rating, sumber dan status verifikasi.
6. Metode: penjelasan singkat kriteria, ROC, SAW, radius dan status data.
7. Admin: login, dashboard, sinkronisasi Google Places, CRUD, survei, verifikasi dan publikasi.

## Aturan UX

- Prioritas default berasal dari admin.
- Pengunjung dapat mengubah urutan hanya untuk permintaan aktif.
- Sediakan tombol naik/turun; drag-and-drop boleh menjadi tambahan.
- Tampilkan status verifikasi secara jelas: `pending`, `verified`, `rejected`.
- Kedai belum lengkap tampil di Jelajah, tetapi tidak masuk rekomendasi resmi.
- Kandidat SAW hanya kedai aktif dengan lima nilai kriteria sah dan terverifikasi.
- Jika kandidat kosong, jelaskan penyebab dan sarankan memperluas radius atau menggeser pin.
- Tampilkan error dekat field yang bermasalah.
- Pertahankan input valid ketika validasi gagal.
- Sediakan loading state untuk peta, sinkronisasi dan penghitungan rekomendasi.
- Sediakan empty state, error state dan retry action.

## Identitas visual

- Gunakan palet yang terinspirasi kopi dan lanskap Gunungkidul, bukan warna default Tailwind tanpa penyesuaian.
- Gunakan token dari `DESIGN-SYSTEM-Gunkid-on-Coff.md`; jangan menyebarkan nilai hex mentah ke banyak file.
- Pilih typography yang mudah dibaca; gunakan display typeface hanya bila sesuai Figma.
- Hindari gradient berlebihan, glassmorphism generik, kartu tiga kolom yang repetitif dan dekorasi tanpa fungsi.
- Prioritaskan foto kedai/lanskap berizin, alt text dan fallback saat gambar gagal.
- Gunakan whitespace, hierarchy dan kontras untuk membantu pengguna memahami rekomendasi.

## Responsive dan aksesibilitas

- Rancang mobile-first.
- Uji minimal mobile, tablet dan desktop.
- Target area sentuh minimal 44px.
- Semua fungsi penting dapat digunakan dengan keyboard.
- Sediakan focus-visible yang jelas.
- Gunakan label form yang nyata, bukan placeholder sebagai label.
- Jaga kontras teks dan kontrol.
- Gunakan semantic HTML dan heading berurutan.
- Hormati `prefers-reduced-motion`.
- Jangan membuat animasi menghalangi peta, form, tabel atau pembacaan hasil.
- Jika peta gagal, daftar kedai dan hasil tetap dapat digunakan.

## Peta dan lokasi

- Tampilkan atribusi OpenStreetMap sesuai kebijakan tile.
- Bedakan marker lokasi pengunjung dan marker kedai.
- Radius form dalam kilometer; lingkaran Leaflet dalam meter.
- Validasi lintang, bujur dan radius sebelum permintaan dikirim.
- Tangani izin lokasi ditolak, timeout, browser tidak mendukung geolocation dan kegagalan tile.
- Jangan memasukkan koordinat pengunjung ke URL, log, riwayat atau ekspor publik.

## Implementasi komponen

Sebelum membuat komponen baru, periksa komponen Blade/Tailwind yang sudah ada. Reuse komponen untuk:

- Button dan link CTA.
- Input, select, checkbox dan error message.
- Badge status data.
- Card kedai.
- Rating.
- Empty/error/loading state.
- Modal dan panel perhitungan.
- Header, navigation dan footer.

Pisahkan data, struktur Blade, styling dan interaksi JavaScript. Hindari inline style kecuali ada alasan kuat.

## Validasi visual

Setelah implementasi:

1. Jalankan build aset.
2. Buka halaman pada viewport mobile, tablet dan desktop.
3. Bandingkan dengan Figma atau screenshot acuan.
4. Periksa overflow horizontal, wrapping tombol, fokus keyboard, kontras, state loading/error dan gambar gagal.
5. Perbaiki perbedaan paling terlihat sebelum menambah dekorasi.
6. Pastikan perubahan tidak merusak alur rekomendasi atau halaman admin.

## Batasan

- Jangan memasukkan kuesioner ke alur website utama.
- Jangan memakai data Google Maps sebagai fakta survei untuk harga, fasilitas, suasana atau akses tanpa bukti.
- Jangan menampilkan data `pending` sebagai data terverifikasi.
- Jangan menyimpan API key pada Blade, JavaScript, HTML, database atau commit.
- Jangan mengubah rumus ROC, SAW atau Haversine hanya demi tampilan.
- Jangan menghapus pekerjaan pengguna yang sudah ada.

# Gunkid on Coff — Modul dan progres proyek

[Rencana utama](RENCANA-Gunkid-on-Coff.md) · [Database](DATABASE-Gunkid-on-Coff.md) · [Metode ROC–SAW](METODE-ROC-SAW.md) · [Skenario pengujian](PENGUJIAN-Gunkid-on-Coff.md)

**Posisi proyek saat ini** — M01–M06 selesai untuk fondasi aplikasi, autentikasi admin, pengelolaan kedai, sinkronisasi/pratinjau Google Places, rubrik C1–C5, observasi berversi, snapshot rating, survei langsung dan verifikasi. Akun admin pertama belum dibuat; buat secara interaktif melalui `php artisan admin:create`. Titik acuan C4 demo masih `pending`, sehingga perlu diverifikasi sebelum dipakai sebagai titik penelitian resmi. Kuesioner bukan dependensi website; hanya artefak penelitian opsional. Data awal dapat berasal dari Google Places API resmi, lalu diverifikasi admin melalui survei langsung. M07 merupakan pekerjaan berikutnya.

## 1. Pekerjaan dan dependensi

| Modul | Lingkup | Membutuhkan | Bukti selesai |
|---|---|---|---|
| M01 | Fondasi PHP, Laravel 13, koneksi database dan aset | Lingkungan lokal | Versi runtime dan mesin database aktual, hasil migrasi awal, halaman lokal dan hasil build |
| M02 | Migrasi, relasi dan data awal | M01 | Lima kriteria, master fasilitas dan wilayah, sumber data, status verifikasi, relasi serta kunci unik dapat diuji |
| M03 | Login, sesi dan dashboard admin | M02 | Admin aktif dapat masuk, melihat ringkasan dan keluar. Akses panel dibatasi ke admin |
| M04 | Sinkronisasi Google Places dan data kedai | M03 | Pratinjau sinkronisasi, Place ID, upsert aman, tambah, baca, perbarui, arsipkan dan ekspor tanpa duplikasi |
| M05 | Rubrik, observasi berversi, rating dan nilai alternatif | M04 | C1–C5 dapat ditelusuri ke sumber, snapshot rating dan histori observasi. Data belum lengkap ditandai |
| M06 | Survei langsung dan verifikasi data | M04, M05 | Harga, fasilitas, suasana, akses dan bukti survei dapat diubah admin; data perkiraan ditandai |
| M07 | Prioritas default website | M03 | Admin menetapkan satu urutan C1–C5 yang valid dan dapat menerbitkan versi baru |
| M08 | Pembobotan ROC | M07 | Urutan default dan urutan pribadi memetakan bobot ke kode yang benar; jumlah bobot satu |
| M09 | Matriks dan pemeringkatan SAW | M08 | Normalisasi cost dan benefit, kontribusi, skor penuh dan peringkat cocok dengan contoh manual |
| M10 | Geolokasi, peta dan Haversine | M04 | GPS, pin manual, radius, marker serta kasus batas lolos uji |
| M11 | Alur rekomendasi terpadu | M06, M09, M10 | Urutan pribadi, seleksi radius, kandidat terverifikasi, kalkulasi, rincian dan ekspor memakai kandidat yang sama |
| M12 | Beranda, Jelajah, detail dan halaman metode | M04, M11 | Pengunjung dapat menyelesaikan alur dari beranda ke detail tanpa akun |
| M13 | Tema, interaksi, animasi dan aksesibilitas | M12 | Hasil pemeriksaan HP, tablet, desktop, papan ketik dan preferensi gerak |
| M14 | Pengujian website | M13 | Tabel keluaran aktual untuk autentikasi, CRUD, sinkronisasi API, peta, rekomendasi dan aksesibilitas |
| M15 | Validasi, dokumentasi dan deployment | M11, M14 | Angka cocok dengan manual, instalasi dapat diulang, konfigurasi API aman dan demonstrasi tersedia |

## 2. Daftar periksa implementasi

### Fondasi dan pengelolaan data

- [x] **M01** — Buat `web/` mengikuti [persiapan lokal](RENCANA-Gunkid-on-Coff.md). Pastikan terminal memakai PHP yang sesuai Laravel. Catat `php artisan about`, versi server database, `migrate:status` dan `npm.cmd run build`.
- [x] **M02** — Buat tabel induk dahulu, lalu tabel berelasi sesuai [rancangan database](DATABASE-Gunkid-on-Coff.md). Periksa satu instalasi dari skema kosong di database uji.
- [x] **M03** — Sediakan mekanisme pembuatan akun admin, halaman masuk, pembatasan rute, dashboard dan logout.
- [x] **M04** — Tambahkan sinkronisasi Google Places API resmi berdasarkan wilayah. Tampilkan pratinjau, cegah duplikasi Place ID, simpan sumber dan waktu sinkronisasi, serta jangan menimpa nilai terverifikasi tanpa konfirmasi.
- [x] **M05** — Tambahkan CRUD kedai, koordinat, menu, fasilitas, foto berizin, status draf/aktif/arsip, verifikasi admin dan pratinjau CSV.
- [x] **M06** — Terapkan [rubrik observasi](METODE-ROC-SAW.md), input survei langsung berversi, pemeriksaan kelengkapan, sumber bukti, status `pending`/`verified`/`rejected` dan penghitungan ulang nilai jika sumber berubah.

### Pengolahan preferensi dan rekomendasi

- [ ] **M07** — Buat pengaturan prioritas default admin. Validasi lima kode unik, simpan versi, dan sediakan fallback bila belum ada prioritas.
- [ ] **M08** — Buat `Roc` sebagai layanan PHP yang menerima satu permutasi lima kode dan mengembalikan bobot per kode. Uji urutan default, P1 dan P2.
- [ ] **M09** — Buat `Saw` yang menerima kandidat terverifikasi dan bobot. Tampilkan nilai pembanding, matriks normalisasi, kontribusi dan hasil pengurutan. Uji satu kandidat, kosong dan seri.
- [ ] **M10** — Buat `Haversine` dan peta Leaflet. Periksa kesesuaian titik, meter pada lingkaran peta dan kilometer pada form.
- [ ] **M11** — Hubungkan form rekomendasi dengan `Recommendation`. Gunakan seluruh kandidat sah dan terverifikasi dalam radius sebelum menghitung minimum dan maksimum. Cocokkan hasil publik, admin dan ekspor.

### Antarmuka dan bukti penelitian

- [ ] **M12** — Buat halaman publik, detail menu dan fasilitas, peta, status verifikasi, sumber Google Maps/survei, serta petunjuk membaca skor.
- [ ] **M13** — Terapkan tema Gunungkidul, tombol prioritas yang dapat dipakai tanpa menyeret, responsif dan pengaturan gerak pada perangkat.
- [ ] **M14** — Jalankan [kasus Black Box](PENGUJIAN-Gunkid-on-Coff.md) untuk fungsi website: admin, CRUD, API, verifikasi, peta, rekomendasi, keamanan dan aksesibilitas. Lampirkan keluaran, perbaikan dan uji ulang.
- [ ] **M15** — Cocokkan angka dengan [buku kerja validasi](tools/Validasi-ROC-SAW.xlsx), dokumentasikan instalasi dan deployment, lindungi konfigurasi API, siapkan backup serta demonstrasi perubahan pemenang ketika prioritas/radius berubah.

## 3. Catatan pelaksanaan

Isi satu baris untuk setiap modul atau pengujian ulang. Gunakan status *Dikerjakan*, *Perlu perbaikan* atau *Selesai* sesuai bukti. Modul tanpa catatan dan tanpa centang berstatus *Belum dimulai*.

| Tanggal | Modul | Status | Versi aplikasi atau data | Bukti dan hasil | Tindak lanjut |
|---|---|---|---|---|---|
| 2026-12-16 | M01–M02 | Selesai | Laravel 13.47.0; PHP 8.5.7; MariaDB 10.4.32 | Seluruh migrasi berstatus Ran pada `gunkid_on_coff_v2`; `database:check` menunjukkan 18 kapanewon, 5 kriteria, 7 fasilitas, 1 titik demo pending, 0 kedai; halaman lokal HTTP 200; `npm.cmd run build` berhasil; PHPUnit: SQLite 17 lulus/2 dilewati dan MariaDB 18 lulus. Uji mencakup sumber, status verifikasi, relasi, kunci unik dan histori prioritas. | Lanjut M03. Sebelum data penelitian: tetapkan dan verifikasi titik C4. Perbaiki tabel hak akses MariaDB/XAMPP agar akun aplikasi terpisah dapat dibuat, lalu uji target MySQL 8.4 LTS. |
| 2026-12-16 | M03 | Selesai | Laravel 13.47.0; autentikasi admin | Login menolak akun non-admin/tidak aktif; dashboard dilindungi middleware yang memeriksa status terkini dari database; sesi diregenerasi dan dihapus saat logout; audit login/logout; batas 5 percobaan per email/IP per menit; dashboard menampilkan ringkasan kedai, sinkronisasi dan kesiapan titik C4. `admin:create` meminta kata sandi tersembunyi, minimal 12 karakter, hash kata sandi dan mencatat pembuatan tanpa mengubah akun lama. PHPUnit fokus M03: SQLite 11/11 dan MariaDB 11/11. Suite penuh: SQLite 28 lulus/2 dilewati; MariaDB 29 lulus. Halaman login HTTP 200; dashboard tamu HTTP 302 ke login; build dan `composer validate --strict` berhasil. | Buat akun admin pertama secara lokal melalui `php artisan admin:create --name="Nama Admin" --email="email"`. Jangan gunakan akun database `root` di staging/production; pulihkan tabel hak akses XAMPP atau siapkan akun aplikasi terpisah. Lanjut M04 setelah konfigurasi Places API tersedia. |
| 2026-12-16 | M04–M06 | Selesai | Laravel 13.47.0; data kedai, rubrik C1–C5 dan survei berversi | Admin dapat membuka **Data penelitian** dari daftar kedai. Form menyimpan harga menu sebagai snapshot `direct_survey`, tujuh fasilitas dengan sumber/tanggal/status, observasi C3–C4 berversi, snapshot rating C5, bukti survei dan audit log. Status `pending` dipetakan aman ke observasi `draft`; verifikasi baru menonaktifkan versi current lama. Histori observasi dan rating tampil tanpa menimpa data lama. Test fitur M05–M06: 2/2 lulus; suite SQLite: 44 lulus/2 dilewati; Pint dan Vite build berhasil. | Verifikasi titik acuan C4 melalui admin sebelum survei resmi. Lanjut M07: prioritas default admin dan penerbitan versi.
| — | — | — | — | — | — |

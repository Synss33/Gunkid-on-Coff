# Gunkid on Coff — Pengujian Black Box dan validasi perhitungan

[Rencana utama](RENCANA-Gunkid-on-Coff.md) · [Modul M14 dan M15](MODUL-PROGRES-Gunkid-on-Coff.md) · [Metode dan hitungan manual](METODE-ROC-SAW.md) · [Buku kerja validasi](tools/Validasi-ROC-SAW.xlsx)

**Status** — Dokumen ini menetapkan masukan dan hasil yang diharapkan untuk website. Kolom hasil aktual aplikasi masih kosong karena implementasi belum dimulai. Seluruh contoh A, B dan C adalah data simulasi. Kuesioner tidak menjadi dependensi pengujian website.

**Pemeriksaan alat bantu pada 15 Desember 2026** — Rumus buku kerja diperiksa dengan HyperFormula 3.5.0. Skenario S1–S8 memberikan hasil sesuai acuan. Skor S1–S3 juga cocok dengan perhitungan pecahan eksak. Pengujian M14 dan M15 menggunakan keluaran aplikasi yang akan dicatat terpisah.

## 1. Cara menggunakan alat pembanding

1. Buka [Validasi-ROC-SAW.xlsx](tools/Validasi-ROC-SAW.xlsx) dan simpan satu salinan untuk setiap skenario. Sel kuning berisi masukan yang dapat diganti. Pertahankan rumus di sel lain.
2. Di **Simulasi**, `B5` berisi radius dalam km, `D5` lintang, `F5` bujur dan `H5` mode prioritas. Gunakan `P1` untuk mendahulukan harga atau `P2` untuk mendahulukan aksesibilitas. Mode `Bebas` memakai posisi 1–5 pada `D9:D13`.
3. Lembar **Data** menampung maksimal 20 kedai terverifikasi, lengkap dengan koordinat dan nilai mentah C1–C5. Bandingkan kolom jarak dan status masuk dengan hasil aplikasi. Batas kapasitas ini berlaku pada templat Excel. Jika sampel lebih besar, perluas seluruh rentang terkait sebelum menghitung. Membagi kandidat dalam beberapa kelompok mengubah pembanding SAW.
4. Periksa **Matriks** untuk melihat nilai minimum dan maksimum dari kandidat dalam radius. **Hitung** memperlihatkan normalisasi, kontribusi, skor dan peringkat. Cocokkan juga dengan pecahan dalam [contoh hitung manual](METODE-ROC-SAW.md).
5. Setelah aplikasi berjalan, masukkan skor presisi penuh dan peringkat aplikasi ke kolom `E` dan `F` pada **Banding** sesuai kode kedai. Kosongkan keduanya untuk alternatif yang tidak muncul. Cocokkan daftar kode keluaran dengan kandidat agar hasil ekstra atau hasil yang hilang terdeteksi. Simpan bersama bukti pengujian.

## 2. Acuan numerik M15

Titik pengunjung `(-7.9670000, 110.6000000)`. Gunakan tiga koordinat dan nilai C1–C5 dari [contoh perhitungan](METODE-ROC-SAW.md). P1 adalah `C1, C2, C3, C4, C5`. P2 adalah `C4, C3, C5, C2, C1`.

| ID | Masukan | Hasil yang diharapkan |
|---|---|---|
| S1 | Radius 5 km, P1 | B di posisi 1 dengan 0,9775. A di posisi 2 dengan 0,783166666667. C di luar radius. |
| S2 | Radius 5 km, P2 | A di posisi 1 dengan 0,9540. B di posisi 2 dengan 0,885833333333. C di luar radius. |
| S3 | Radius 6 km, P1 | C, B, A berturut-turut dengan 1, 0,776444444444 dan 0,615666666667. |
| S4 | Radius 2 km, P1 | Hanya A masuk. Lima hasil normalisasi dan skor akhir semuanya 1. |
| S5 | Radius 0,5 km, P1 | Kandidat kosong. Tanpa perhitungan minimum, maksimum atau pembagian. |
| S6 | Radius 5 km, P1. Samakan kelima nilai B dengan A | A dan B sama-sama di posisi 1 dengan skor 1. Kode ditampilkan berurutan. |
| S7 | Radius 5 km, P1. Kosongkan C5 milik B | B ditandai belum lengkap. A satu-satunya kandidat sah dan memiliki skor 1. |
| S8 | Radius 5 km, titik tambahan satu bujur dengan pengunjung | Lintang `-7.9220340` berjarak sekitar 4,999991 km dan masuk. Lintang `-7.9220339` berjarak sekitar 5,000002 km dan keluar walau keduanya tampil 5,00 km. |

**Aturan pembandingan yang diusulkan** memakai selisih absolut maksimal `1e-9` untuk bobot, nilai normalisasi, kontribusi dan skor mentah. Untuk jarak Haversine gunakan toleransi `1e-6` km ketika membandingkan dua hasil hitung dari koordinat yang sama. Batas inklusi tetap `jarak <= radius` dengan nilai asli. Keanggotaan, urutan prioritas dan peringkat harus sama persis. Simpan keluaran angka dengan sedikitnya 12 angka desimal untuk pemeriksaan.

Bandingkan juga sampel data lapangan dengan prioritas default dan status verifikasi yang digunakan aplikasi. Catat versi prioritas, versi rubrik, waktu ekstraksi, titik uji, sumber data, dan seluruh alternatif yang dibandingkan. Jangan memakai hasil simulasi sebagai hasil pengujian lapangan.

## 3. Kasus pengujian Black Box M14

Setiap kasus dimulai dari kondisi awal yang dicatat. Kembalikan data contoh ke keadaan awal sebelum berpindah skenario. ID mengacu ke modul [pelaksanaan proyek](MODUL-PROGRES-Gunkid-on-Coff.md).

| ID | Modul | Tindakan atau masukan | Keluaran yang diharapkan |
|---|---|---|---|
| BB01 | M03 | Buka dashboard tanpa login, lalu masuk dengan akun admin aktif dan keluar | Panel memerlukan sesi admin. Login berhasil membuka dashboard. Setelah logout panel kembali meminta login. |
| BB02 | M04 | Tambah kedai Gunungkidul, menu, fasilitas, koordinat dan foto. Ubah harga lalu arsipkan kedai | Perubahan terlihat di detail. Kedai yang diarsipkan hilang dari daftar aktif dan rekomendasi. |
| BB03 | M04 | Impor CSV valid dua kali, lalu masukkan baris dengan kode wilayah tidak dikenal | Jumlah baris stabil. Kesalahan menampilkan nomor baris dan kolom. Data lama tetap utuh. |
| BB04 | M05 | Masukkan dua kopi reguler Rp20.000 dan Rp15.000 serta paket promo Rp10.000 | C1 bernilai Rp15.000 sesuai definisi harga acuan. Seluruh menu tetap terlihat. |
| BB05 | M05 | Isi 5 dari 7 fasilitas tersedia dan seluruh indikator diketahui, lalu kosongkan satu indikator | Awalnya C2 bernilai 3. Setelah perubahan observasi perlu dilengkapi dan kedai dikeluarkan dari pemeringkatan. |
| BB06 | M05 | Masukkan harga nol, skor observasi di luar skala, atau rating tanpa sumber | Form menunjukkan masalah per kolom. Data bermasalah tidak ikut dihitung. |
| BB07 | M04 | Sinkronkan area Gunungkidul dari Google Places dua kali | Pratinjau menampilkan baru/berubah/tetap/gagal. Place ID mencegah duplikasi. Sinkronisasi kedua tidak menggandakan kedai. |
| BB08 | M04 | Sinkronisasi menemukan perubahan nama, rating atau jam buka | Perubahan terlihat sebagai pratinjau. Nilai survei terverifikasi tidak tertimpa otomatis. Admin memilih perubahan. |
| BB09 | M05, M06 | Buka kedai hasil Google Maps yang belum diverifikasi | Kedai berstatus draft/pending dan tidak masuk rekomendasi. Jelajah menampilkan label data belum lengkap. |
| BB10 | M06 | Masukkan harga, fasilitas dan observasi survei langsung, lalu verifikasi | Sumber, tanggal, bukti dan status tersimpan. Nilai lengkap dapat dipakai setelah verifikasi admin. |
| BB11 | M07, M08 | Tetapkan urutan default, pilih P2, lalu kirim kode prioritas berulang | Versi default tersimpan. P2 memetakan bobot benar. Prioritas berulang ditolak. |
| BB12 | M10 | Izinkan lokasi, lalu ulangi dengan izin ditolak dan pilih pin manual | Titik awal, marker dan lingkaran tampak pada kedua alur. Radius 5 km digambar sebesar 5.000 meter. |
| BB13 | M10 | Kirim koordinat di luar rentang, radius kosong, nol atau negatif | Form memberi petunjuk koreksi dan mempertahankan masukan lain yang sah. |
| BB14 | M10, M11 | Pilih radius yang sama dengan jarak mentah satu kandidat, lalu jalankan S8 | Titik tepat di batas disertakan. Dua titik S8 dibedakan menurut jarak presisi penuh. |
| BB15 | M09, M11 | Jalankan S1, ubah prioritas ke P2, lalu kembalikan P1 dan perluas ke 6 km | Pemenang berubah dari B menjadi A lalu C. Rincian matriks mengikuti S1–S3. |
| BB16 | M09, M11 | Jalankan S4–S7 | Kasus satu, kosong, seri dan data tidak lengkap memberi keluaran sesuai acuan. |
| BB17 | M11 | Bandingkan hasil pengunjung, simulasi admin, dan ekspor untuk satu masukan yang sama | Kode kandidat, bobot dan peringkat identik meski tampilan daftar memakai beberapa halaman. |
| BB18 | M12 | Buka detail dari daftar dan peta tanpa akun | Informasi menu, indoor/outdoor, parkir, rating, sumber, status verifikasi dan lokasi sesuai data admin. |
| BB19 | M12 | Buka Jelajah, urutkan jarak dan kembali ke rekomendasi S1 | Jelajah dapat menunjukkan A lebih dekat. Rekomendasi S1 tetap mendahulukan B. |
| BB20 | M13 | Gunakan HP, tablet dan desktop. Susun prioritas lewat tombol dan papan ketik dengan pengurangan gerak aktif | Kontrol dapat dijangkau, urutan tersimpan saat beralih tampilan dan informasi tetap terbaca. |
| BB21 | M10, M13 | Putuskan akses lapisan peta setelah memilih pin | Keterangan kegagalan peta muncul. Daftar dan skor tetap dapat dibaca. |

## 4. Pengujian implementasi saat aplikasi tersedia

Jalankan dari `web/`. Salin konfigurasi pengujian khusus `phpunit.mysql.xml` dari `phpunit.xml`. Template Laravel 13 menggunakan SQLite dalam memori secara bawaan. Ganti nilai `DB_CONNECTION` dan `DB_DATABASE` pada salinan konfigurasi menjadi `mysql` dan `gunkid_on_coff_test`. Isi `DB_HOST`, `DB_PORT`, serta akun uji di `.env.testing` sesuai instance MySQL. Catat `SELECT DATABASE(), VERSION()` dari koneksi pengujian sebelum menjalankan uji yang mengatur ulang tabel.

```powershell
php artisan config:clear
php artisan test --testsuite=Unit
php artisan test --configuration=phpunit.mysql.xml --testsuite=Feature
vendor\bin\pint.bat --test
npm.cmd run build
```

Uji unit memeriksa perhitungan Haversine, ROC dan SAW, termasuk snapshot rating serta versi observasi. Uji integrasi menggunakan data terkontrol untuk memeriksa sinkronisasi, perubahan status kelayakan, audit log dan alur rekomendasi melalui HTTP. Lengkapi dengan pengamatan Black Box dari antarmuka pengguna.

## 5. Format catatan hasil

Isi perangkat, peramban, versi aplikasi, mesin database, data uji, tanggal dan penguji. Gunakan satu baris per kasus fungsi dan satu baris per alternatif untuk angka. Tulis *Belum diuji*, *Lulus* atau *Gagal* berdasarkan bukti. Simpan kejadian gagal bersama hasil uji ulang.

| ID kasus | Keluaran aktual | Status | Bukti | Perbaikan dan uji ulang |
|---|---|---|---|---|
| — | — | Belum diuji | — | — |

| Skenario | Kedai | Nilai manual | Nilai aplikasi | Selisih absolut | Peringkat manual | Peringkat aplikasi | Status |
|---|---|---:|---:|---:|---:|---:|---|
| — | — | — | — | — | — | — | Belum diuji |

Pada laporan penelitian, cantumkan jumlah kasus direncanakan, dijalankan, lulus dan gagal. Persentase kelulusan fungsi dihitung dari `100 × jumlah lulus / jumlah dijalankan` bila ada kasus dijalankan. Laporkan kesesuaian peringkat dan selisih numerik secara terpisah. Kesesuaian hitungan mengukur apakah implementasi mengikuti metode penelitian.

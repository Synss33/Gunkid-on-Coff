# Gunkid on Coff — Rencana sistem pendukung keputusan

**Tujuan aplikasi** adalah membantu pengunjung memilih coffee shop di Kabupaten Gunungkidul berdasarkan prioritas pribadi. Pengunjung memilih titik dan radius pada peta, mengurutkan lima kriteria, lalu menerima peringkat beserta penjelasan skornya.

**Status proyek** — Rancangan website berdasarkan BAB I dan BAB II [dokumen penelitian](<SISTEM PENDUKUNG KEPUTUSAN REKOMENDASI COFFEE SHOP BERDASARKAN PREFERENSI PENGUNJUNG MENGGUNAKAN METODE RANK ORDER CENTROID.docx>). Implementasi aplikasi dimulai pada M01. Data awal dapat disinkronkan dari Google Maps melalui Google Places API resmi, lalu diperiksa dan dilengkapi admin berdasarkan survei langsung. Data sintetis hanya untuk pengujian.

| Dokumen | Gunakan untuk |
|---|---|
| [Modul dan progres](MODUL-PROGRES-Gunkid-on-Coff.md) | Menentukan urutan kerja, dependensi, dan bukti penyelesaian M01–M15 |
| [Rancangan database](DATABASE-Gunkid-on-Coff.md) | Membuat migrasi, mengelola sumber data, sinkronisasi Google Places, dan mengisi templat [kedai](tools/template/kedai.csv), [menu](tools/template/menu.csv) serta [observasi](tools/template/observasi.csv) |
| [Metode ROC dan SAW](METODE-ROC-SAW.md) | Menyiapkan instrumen, menghitung bobot, dan menelusuri skor setiap alternatif |
| [Pengujian](PENGUJIAN-Gunkid-on-Coff.md) | Menjalankan uji Black Box dan membandingkan keluaran dengan perhitungan manual |
| [Buku kerja Excel](tools/Validasi-ROC-SAW.xlsx) | Mencoba radius dan prioritas, memeriksa rumus, serta mencatat hasil aktual |

## 1. Kesesuaian dengan penelitian

Judul pada sampul mencantumkan **Rank Order Centroid (ROC)** untuk pembobotan dan **Simple Additive Weighting (SAW)** untuk pemeringkatan. Keduanya menjadi inti aplikasi. Tabel berikut mengikuti urutan rumusan masalah pada bagian 1.2.

| Acuan Word | Keluaran aplikasi | Modul | Bukti yang diperlukan |
|---|---|---|---|
| 1.2 butir 1 dan 1.3 | Perbandingan lima kriteria, menu, fasilitas, dan lokasi di Gunungkidul | M02–M06, M11 | Detail sesuai survei dan data publik, histori sumber, marker sesuai koordinat |
| 1.2 butir 2 dan 1.4 | Prioritas default admin, penyesuaian oleh pengunjung, bobot ROC | M07–M08 | Urutan default tersimpan dan bobot per kode kriteria |
| 1.2 butir 3 | Matriks keputusan, normalisasi, skor SAW, dan urutan hasil | M09, M11 | Nilai tiap tahap dapat ditelusuri sampai data asal |
| 1.2 butir 4 | Pilihan titik dan radius sebelum pemeringkatan | M10–M11 | Kandidat di luar radius tidak memengaruhi nilai minimum atau maksimum |
| 1.2 butir 5 dan BAB II Pengujian Black Box | Hasil pengujian fungsi dan kesesuaian hitungan | M13–M15 | Catatan kasus, keluaran aktual, selisih, peringkat, dan bukti |

**Batas penelitian** mengikuti bagian 1.3. Aplikasi menampilkan rating publik agregat beserta sumber dan tanggalnya. Ulasan pengguna, pemesanan, dan navigasi rute berada di luar cakupan. Pengunjung dapat memakai seluruh alur rekomendasi tanpa akun. Admin mengelola data terpusat sesuai BAB II.

### Keputusan implementasi yang dikunci

Keputusan berikut menjadi acuan utama saat implementasi. Jika ada perubahan, catat alasan, tanggal dan dampaknya pada modul terkait sebelum kode diubah.

| Topik | Keputusan yang direkomendasikan | Alasan |
|---|---|---|
| Sumber data awal | Gunakan Google Places API resmi melalui backend untuk menemukan kedai dan melengkapi identitas dasar. Jangan scraping Google Maps. | Legal, dapat diulang, dan mengurangi input awal manual. |
| Sinkronisasi | Sinkronisasi dilakukan admin secara manual dengan pratinjau, perbandingan perubahan, persetujuan dan catatan hasil. Queue serta retry dipakai saat jumlah data meningkat. | Mencegah data publik tertimpa otomatis dan mengendalikan kuota API. |
| Field Google | Simpan hanya Place ID, nama, alamat, koordinat, URL Maps, telepon, situs, jam buka, rating, jumlah ulasan, tingkat harga bila tersedia, waktu pengambilan dan sumber. Jangan menyimpan API key atau payload mentah tanpa kebutuhan. | Data minimum lebih aman dan mudah dipelihara. |
| Foto | Foto hero dan galeri utama harus milik sendiri atau berizin. Foto Google hanya ditampilkan jika penggunaan, atribusi dan penyimpanannya sesuai ketentuan Google. | Mengurangi risiko hak cipta dan perubahan URL foto. |
| Status publikasi | Gunakan `draft`, `active` dan `archived` untuk menentukan apakah kedai tampil di website. | Status publikasi berbeda dari status verifikasi. |
| Status verifikasi | Gunakan `pending`, `verified` dan `rejected`. Status asal data tidak menggantikan status verifikasi; sumber data disimpan pada `source_type`. | Menghindari tumpang tindih antara asal data dan kelayakan data. |
| Sumber nilai | Simpan `source_type`: `google_places`, `official_source`, `direct_survey` atau `admin_input`. Untuk C1–C4, nilai rekomendasi wajib berasal dari survei langsung atau bukti resmi yang diperiksa admin. | Google Places tidak cukup untuk membuktikan harga, fasilitas, suasana dan akses. |
| Prioritas sumber | Jika terjadi perbedaan, gunakan urutan: survei langsung terverifikasi, sumber resmi terverifikasi, Google Places, lalu input perkiraan admin. | Menentukan nilai yang dipakai secara konsisten. |
| Rating C5 | Gunakan rating Google Places sebagai C5 utama karena sumbernya konsisten untuk seluruh kedai. Simpan snapshot rating, jumlah ulasan, URL/Place ID dan waktu pengambilan. | Mencegah dua rating aktif dengan tanggal berbeda. |
| Harga C1 | Gunakan harga positif terendah dari kopi reguler satu porsi, tanpa promo, paket atau tambahan, berdasarkan menu yang diperiksa admin. | Definisi cost tetap konsisten antarkedai. |
| Fasilitas C2 | Gunakan tujuh indikator rubrik. Nilai kosong berarti belum diperiksa dan tidak boleh dihitung sebagai nol. | Membedakan “tidak tersedia” dari “belum diketahui”. |
| Aksesibilitas C4 | Gunakan empat indikator: kondisi jalan, penanda masuk, akses drop-off/parkir dan jarak ke satu titik acuan tetap. Skor = 1 + jumlah indikator terpenuhi, maksimum 5. | Menghilangkan ketidakkonsistenan jumlah indikator. |
| Titik acuan C4 | Gunakan satu titik acuan penelitian yang ditetapkan admin sebelum survei, default konseptual Alun-Alun Wonosari. Simpan nama dan koordinatnya sebagai data master; jangan mengubahnya di tengah periode survei. | Hasil C4 harus dapat dibandingkan dan direproduksi. |
| Histori observasi | Simpan setiap survei sebagai versi baru. Jangan menghapus versi lama. Tandai observasi aktif/terverifikasi dan simpan waktu, admin, sumber serta bukti. | Perubahan skor dapat diaudit dan direproduksi. |
| Kelayakan rekomendasi | Hanya kedai `active` dengan koordinat terverifikasi dan nilai C1–C5 terverifikasi yang masuk SAW. Kedai lain tetap boleh tampil di Jelajah dengan alasan tidak dapat dibandingkan. | Mencegah data perkiraan memengaruhi peringkat. |
| Prioritas pengunjung | Admin menetapkan satu urutan default C1–C5 berversi. Pengunjung dapat mengubah urutan pada permintaan aktif tanpa akun; pilihan itu tidak disimpan sebagai data survei. | Website tetap berjalan tanpa kuesioner dan tetap personal. |
| Posisi pengunjung | Koordinat hanya dipakai selama request, tidak disimpan ke URL, log, histori atau ekspor publik. | Perlindungan privasi. |
| Audit admin | Catat login penting, sinkronisasi, perubahan nilai, verifikasi, publikasi, arsip dan penghapusan pada audit log. | Perubahan data penelitian harus dapat ditelusuri. |
| Deployment | Pisahkan `local`, `staging` dan `production`. Gunakan HTTPS, environment secret, backup berkala, queue worker dan prosedur restore sebelum rilis. | Mengurangi risiko kehilangan data dan kebocoran API key. |

**Keputusan minimum sebelum M01–M02:** tetapkan titik acuan C4 beserta koordinatnya, aktifkan akun Google Cloud dan kuota API, siapkan status enum, tentukan akun admin awal, dan sediakan database pengujian terpisah. Warna final frontend tetap mengikuti `DESIGN-SYSTEM-Gunkid-on-Coff.md` setelah dibandingkan dengan export Figma.

### Lima kriteria yang dinilai

| Kode | Kriteria | Jenis | Nilai untuk perhitungan |
|---|---|---|---|
| C1 | Harga | Cost | Satu nilai harga aktual yang mewakili menu dalam rupiah, lebih rendah lebih baik |
| C2 | Fasilitas | Benefit | Skor kelengkapan fasilitas dari observasi |
| C3 | Suasana | Benefit | Skor kenyamanan, desain, pemandangan, dan ketenangan |
| C4 | Aksesibilitas | Benefit | Skor empat indikator: kondisi jalan, penanda masuk, akses drop-off/parkir, dan jarak ke titik acuan tetap |
| C5 | Rating publik | Benefit | Nilai aktual pada platform publik dengan skala yang sama untuk semua tempat |

Jarak pengunjung menentukan **siapa yang ikut dibandingkan**. C4 menilai karakteristik akses lokasi. Sebuah kedai yang lebih jauh dalam radius yang sama dapat memperoleh peringkat lebih tinggi.

BAB II memberi contoh skala 1–5. [Metode website](METODE-ROC-SAW.md) merinci operasional harga, rubrik, sumber data, status verifikasi dan perhitungan. Bagian 1.4 butir pertama pada Word melewatkan fasilitas dalam perbandingan. Rancangan ini mengikuti lima kriteria eksplisit di bagian 1.3 dan BAB II, termasuk C2. Kode harga ditulis C1 secara konsisten.

## 2. Alur dan fitur

### Pengunjung

1. **Beranda dan Jelajah** menampilkan pilihan tempat, pencarian nama, informasi ringkas, filter kapanewon, harga dan fasilitas, serta peta. Tombol utama mengarah ke **Cari rekomendasi**.
2. **Lokasi dan cakupan** memungkinkan pengunjung memakai GPS setelah memberi izin atau memasang pin secara manual. Tampilkan titik awal, lingkaran radius dalam km, dan marker kedai. Jika izin ditolak, pengunjung tetap dapat memilih titik pada peta.
3. **Prioritas** menampilkan urutan default yang ditetapkan admin. Pengunjung bisa menyeret kriteria atau menggunakan tombol naik/turun dan mengembalikan urutan default. Pengunjung tidak perlu membuat akun dan perubahan hanya berlaku pada permintaan aktif.
4. **Hasil rekomendasi** menampilkan peringkat SAW, skor, jarak garis lurus, harga, rating, dan ringkasan alasan. Panel “Lihat perhitungan” memperlihatkan prioritas, bobot, nilai asli, normalisasi, dan kontribusi setiap kriteria. Pengunjung dapat mengubah radius atau prioritas lalu menghitung ulang.
5. **Detail kedai** memuat foto, alamat, menu dan harga, jam buka, area indoor/outdoor, kursi, parkir, fasilitas, suasana, kondisi akses, sumber rating, tanggal verifikasi, dan titik pada peta. Halaman metode menjelaskan cara membaca hasil.

Pengurutan terdekat tersedia di Jelajah. Halaman rekomendasi selalu mengurutkan nilai preferensi SAW dari terbesar. Jika kandidat kosong, tampilkan saran memperluas radius atau menggeser pin. Informasi yang belum terkumpul ditandai agar pengunjung tahu mengapa suatu tempat belum dapat dibandingkan.

### Admin

- Masuk melalui akun admin Laravel. Dashboard menampilkan jumlah kedai, kelengkapan data, status verifikasi, dan waktu sinkronisasi terakhir.
- Sinkronkan coffee shop dari Google Places API berdasarkan wilayah Gunungkidul. Tampilkan pratinjau, kuota/peringatan API, duplikasi Place ID, serta data yang akan diperbarui sebelum menyimpan.
- Kelola kedai, koordinat, status publikasi, menu, fasilitas, foto, observasi berversi dan sumber rating. Data dari Google Maps berstatus `pending` sampai diperiksa admin.
- Kelola deskripsi dan rubrik lima kriteria. Tampilkan nilai C1–C5 beserta alasan penilaian dan data asalnya.
- Tetapkan urutan prioritas default C1–C5. Pengunjung dapat menggantinya pada permintaan aktif tanpa mengubah pengaturan admin.
- Periksa simulasi menggunakan layanan hitung yang sama dengan halaman publik. Ekspor matriks, kontribusi dan peringkat untuk laporan penelitian.

## 3. Teknologi dan alat kerja

BAB II menetapkan arsitektur client–server dengan **PHP dan MySQL**. Pilihan framework, pustaka dan perangkat berikut merupakan keputusan implementasi.

| Kebutuhan | Pilihan | Pemakaian |
|---|---|---|
| Backend | PHP 8.3+ dan Laravel 13 | Route, controller, Form Request, sesi admin, kebijakan akses, layanan perhitungan |
| Data | MySQL 8.4 LTS, InnoDB, Eloquent, Laravel migrations | Target pengujian penelitian, kunci relasi, transaksi, dan data awal kriteria |
| Pengembangan lokal | XAMPP Control Panel, MariaDB dan phpMyAdmin | Mengelola basis data pengembangan di komputer ini |
| Antarmuka | Blade, Tailwind CSS 4, JavaScript, Vite bawaan Laravel | Halaman responsif, kontrol prioritas, pembaruan hasil dan peta |
| Peta | Leaflet 1.9, OpenStreetMap, Browser Geolocation API | Marker, pin, lingkaran radius, atribusi peta, dan lokasi perangkat |
| Data tempat | Google Places API resmi melalui backend | Pencarian awal dan detail tempat melalui Places API (New), rating, jam buka, koordinat, Place ID dan sinkronisasi bersumber |
| Perhitungan | PHP, fungsi trigonometri dan aritmetika presisi penuh | Haversine, agregasi, ROC dan SAW dihitung di server |
| Animasi | GSAP dengan ScrollTrigger dan Lenis | Animasi ringan pada halaman informasi, sesuai preferensi gerak perangkat |
| Pengolahan data | Form admin, Google Places API, queue Laravel, CSV UTF-8, `fgetcsv` dan `fputcsv` PHP | Sinkronisasi kedai, input survei, impor/ekspor menu, kedai serta hasil |
| Alat kerja | VS Code, Git, Composer 2, Node.js 24 LTS, npm | Kode, kontrol versi, dependensi PHP dan pembuatan aset |
| Verifikasi | PHPUnit melalui Artisan, Laravel Pint, DevTools, Microsoft Excel | Uji hitung, sinkronisasi, keamanan dan integrasi, format kode, uji perangkat, pembanding manual |

Referensi teknis tersedia di [Laravel 13](https://laravel.com/docs/13.x/installation), [driver basis data Laravel](https://laravel.com/docs/13.x/database), [Leaflet](https://leafletjs.com/examples/quick-start/) dan [ketentuan layanan tile OSM](https://operations.osmfoundation.org/policies/tiles/).

## 4. Arsitektur aplikasi

Letakkan aplikasi Laravel dalam `web/` saat mengerjakan M01. Dokumen dan buku kerja penelitian tetap dapat dibaca langsung dari folder proyek.

```text
web/
├── app/Http/Controllers/         # pengunjung dan Admin/
├── app/Http/Requests/            # koordinat, radius, prioritas, formulir admin
├── app/Models/                   # entitas dan relasi Eloquent
├── app/Services/Decision/        # DefaultPriority, Haversine, Roc, Saw, Recommendation
├── app/Services/Google/          # Places API (New), normalisasi dan sinkronisasi
├── app/Jobs/                     # sinkronisasi API dan pekerjaan berbasis queue
├── app/Services/Import/          # validasi dan penyimpanan CSV survei
├── database/migrations/          # struktur data
├── database/seeders/             # lima kriteria dan data acuan
├── resources/views/              # Blade untuk publik dan admin
├── resources/js/                 # peta, prioritas, interaksi, animasi
├── resources/css/                # Tailwind dan tema
├── routes/web.php                # rute web dan grup admin
└── tests/                        # Unit/ dan Feature/
```

| Rute yang direncanakan | Tanggung jawab |
|---|---|
| `GET /`, `GET /jelajah`, `GET /kedai/{slug}`, `GET /metode` | Informasi publik, peta dan detail |
| `GET /rekomendasi` | Form lokasi, radius dan urutan prioritas |
| `POST /rekomendasi` | Validasi, seleksi kandidat, ROC, SAW dan penjelasan hasil |
| `GET /admin/login`, `POST /admin/login`, `POST /admin/logout` | Sesi admin |
| `/admin/*` selain login | Dashboard, sinkronisasi Google Places, pengelolaan data, kalkulasi dan laporan dengan otorisasi admin |

Browser mengirim `latitude`, `longitude`, `radius_km` dan `priority[]` berisi kode kriteria berurutan. Server membaca angka penilaian terverifikasi dari database. Layanan `Recommendation` menyaring kedai `active` yang lengkap, terverifikasi dan berada dalam radius, lalu menghitung bobot serta peringkat untuk seluruh kandidat sebelum membagi hasil ke halaman. Posisi pengunjung dipakai selama permintaan berlangsung. Hindari memasukkannya ke URL, log, tabel riwayat atau ekspor publik.

## 5. Persiapan lokal untuk M01

Pemeriksaan 15 Desember 2026 menemukan PHP CLI **8.5.7** dengan `pdo_mysql`, Composer **2.10.1**, Node.js **24.16.0**, npm **11.13.0** dan Git di terminal. XAMPP aktif berada di `C:\xampp1`. PHP bawaannya **8.1.25** berada di bawah syarat Laravel 13. Gunakan PHP CLI terminal dan `php artisan serve` untuk menjalankan aplikasi. Apache XAMPP dapat melayani phpMyAdmin.

### Menyiapkan database

| Lingkungan | Mesin | `DB_CONNECTION` | `DB_PORT` |
|---|---|---|---|
| Pengembangan XAMPP | MariaDB 10.4.32 dari modul berlabel MySQL | `mariadb` | `3306` sesuai `my.ini` lokal |
| Pengujian penelitian | MySQL 8.4 LTS | `mysql` | Port instance MySQL, misalnya `3307` jika 3306 sedang digunakan |

Pada server yang dipilih, buat skema `gunkid_on_coff` dengan `utf8mb4` dan akun aplikasi. Untuk uji integrasi siapkan skema terpisah `gunkid_on_coff_test`. Catat hasil `SELECT VERSION()` dari koneksi aktual saat menguji. Ulangi migrasi dan pengujian pada MySQL agar laporan penelitian mencantumkan mesin yang benar-benar diuji.

### Membuat proyek Laravel satu kali

Jalankan perintah berikut dari folder yang berisi dokumen ini saat memulai M01. Opsi `--no-scripts` memberi kesempatan memilih database sebelum migrasi pertama.

```powershell
php -v
composer --version
node --version
npm.cmd --version
composer create-project laravel/laravel web "13.*" --no-scripts
Set-Location web
Copy-Item .env.example .env
```

Sesuaikan bagian koneksi di `web/.env` dengan akun lokal. Contoh ini menggunakan database pengembangan XAMPP.

```dotenv
APP_NAME="Gunkid on Coff"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gunkid_on_coff
DB_USERNAME=gunkid_app
DB_PASSWORD="ganti_dengan_sandi_akun_lokal"
```

Selesaikan penyiapan dari `web/`. Simpan `composer.lock` dan `package-lock.json` bersama kode. Masukkan contoh konfigurasi tanpa rahasia ke `.env.example`.

Simpan kunci Google Places API hanya di backend melalui environment, misalnya `GOOGLE_MAPS_API_KEY`. Batasi API key dengan API yang diperlukan, batas server/IP dan kuota. Jangan mengirim kunci ke browser, menyimpan kunci di database, atau memasukkannya ke log dan ekspor. Sinkronisasi yang membutuhkan banyak request dijalankan melalui queue dengan retry berbatas dan lock agar tidak berjalan ganda.

```powershell
composer dump-autoload
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan migrate:status
npm.cmd install leaflet@1.9.4 gsap@3 lenis@1
npm.cmd run build
php artisan serve --host=127.0.0.1 --port=8000
```

Buka `http://127.0.0.1:8000`. Untuk pengembangan aset, jalankan `npm.cmd run dev` di terminal kedua dalam `web/`. Setelah proyek dan berkas pengunci dependensi tersedia, gunakan `composer install` dan `npm.cmd ci` untuk pemasangan ulang. Geolokasi perangkat memerlukan localhost atau HTTPS. Uji ponsel melalui HTTPS atau gunakan pin manual.

## 6. Pengalaman pengguna dan identitas visual

- Gunakan nuansa perbukitan Gunungkidul, warna kopi, krem, hijau dan terakota. Gunakan judul serif serta teks isi sans-serif yang mudah dibaca. Prioritaskan keterbacaan angka, urutan kriteria dan tombol hitung.
- Beranda dapat memakai foto lebar dan cerita singkat daerah. Gunakan foto milik sendiri atau berizin, teks alternatif, dan ilustrasi pengganti saat foto belum ada. Sediakan galeri geser pada HP.
- Di desktop, letakkan daftar hasil berdampingan dengan peta. Di HP, sediakan perpindahan daftar dan peta tanpa kehilangan lokasi atau prioritas. Tampilkan atribusi OpenStreetMap. Daftar dan perhitungan tetap terbaca saat gambar peta gagal dimuat.
- Sediakan kontrol papan ketik, fokus terlihat, tombol sentuh minimal 44 piksel dan label yang menjelaskan arti skor. Nonaktifkan gerakan dekoratif saat `prefers-reduced-motion` aktif. Hindari kendali gulir global pada peta, form dan tabel.
- Favorit lokal dan pencarian kalimat seperti “kopi murah ada Wi-Fi” merupakan tambahan untuk Jelajah setelah fungsi inti teruji. Filter teks tidak mengubah bobot penelitian.

## 7. Kriteria selesai

- [ ] Data kedai dari Google Places dan survei langsung dapat ditelusuri ke sumber, waktu pengambilan, dan status verifikasinya.
- [ ] Admin dapat menyinkronkan data awal, memperbarui seluruh data inti, memverifikasi kedai, dan menetapkan prioritas default yang valid.
- [ ] Perbedaan data Google dan data terverifikasi tampil sebagai pratinjau dan tidak menimpa nilai secara otomatis.
- [ ] Histori observasi, rating, sinkronisasi dan audit admin dapat direproduksi.
- [ ] Pengunjung bisa memilih lokasi, radius dan lima prioritas, lalu memahami skor, menu, fasilitas dan lokasi setiap hasil.
- [ ] Hanya kedai dalam radius dengan data lengkap yang menentukan normalisasi. Perubahan preferensi dan cakupan menghasilkan perhitungan ulang yang sesuai contoh manual.
- [ ] Uji fungsional, sinkronisasi API, audit log, bukti perhitungan, pengujian pada MySQL, serta tampilan HP, tablet dan desktop tercatat di [dokumen pengujian](PENGUJIAN-Gunkid-on-Coff.md).
- [ ] Dokumentasi instalasi sesuai implementasi, environment staging/production aman, backup dapat dipulihkan, data demonstrasi dipisahkan dari data penelitian, dan status semua modul didukung bukti.

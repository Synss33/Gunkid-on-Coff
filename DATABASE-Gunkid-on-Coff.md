# Gunkid on Coff — Rancangan database dan pengumpulan data

[Rencana utama](RENCANA-Gunkid-on-Coff.md) · [Metode penilaian](METODE-ROC-SAW.md) · [Modul dan progres](MODUL-PROGRES-Gunkid-on-Coff.md) · [Pengujian](PENGUJIAN-Gunkid-on-Coff.md)

## 1. Struktur data

Gunakan migrasi Laravel, InnoDB dan `utf8mb4_unicode_ci`. Target penelitian adalah MySQL 8.4. Pengembangan lokal dapat menggunakan MariaDB melalui XAMPP. Gunakan `BIGINT UNSIGNED` untuk ID dan kunci asing, waktu pencatatan `created_at` dan `updated_at` pada entitas, serta `DATE` untuk tanggal pengamatan. Simpan angka dalam tipe numerik tanpa simbol mata uang atau pemisah ribuan.

```mermaid
erDiagram
    districts ||--o{ coffee_shops : wilayah
    coffee_shops ||--o{ menu_items : menawarkan
    coffee_shops ||--o{ coffee_shop_photos : menampilkan
    coffee_shops ||--o{ coffee_shop_facilities : memiliki
    facilities ||--o{ coffee_shop_facilities : jenis
    coffee_shops ||--o| observations : observasi_aktif
    observations ||--o{ alternative_scores : hasil
    criteria ||--o{ alternative_scores : ukuran
    users ||--o{ observations : memverifikasi
    coffee_shops ||--o{ coffee_shop_sources : bersumber
    coffee_shops ||--o{ coffee_shop_syncs : disinkronkan
    coffee_shops ||--o{ coffee_shop_rating_snapshots : rating
    coffee_shops ||--o{ audit_logs : diaudit
    reference_points ||--o{ observations : acuan
    users ||--o{ audit_logs : melakukan
    criteria ||--o{ criteria_priorities : prioritas
    users ||--o{ criteria_priorities : menerbitkan
```

### Lokasi, menu dan fasilitas

| Tabel | Kolom utama | Aturan |
|---|---|---|
| `users` | `id`, `name`, `email`, `password`, `role`, `is_active` | Email unik, kata sandi di-hash melalui Laravel. Panel hanya untuk admin aktif. |
| `districts` | `id`, `code`, `name` | Kode kapanewon unik dari daftar wilayah Gunungkidul yang telah diverifikasi. Simpan sebagai teks agar nol di depan tetap ada. |
| `coffee_shops` | `id`, `district_id`, `slug`, `name`, `address`, `latitude`, `longitude`, `description`, `opening_hours`, `seat_count`, `seat_types`, `phone`, `website_url`, `google_place_id`, `google_maps_url`, `google_price_level`, `google_synced_at`, `verification_status`, `verified_by`, `verified_on`, `status` | `slug` unik dan stabil. `google_place_id` unik bila tersedia. `status` berupa `draft`, `active` atau `archived`; `verification_status` berupa `pending`, `verified` atau `rejected`. Sumber tiap nilai disimpan pada tabel sumber/bukti. Indeks gabungan `status, district_id`. |
| `menu_items` | `id`, `coffee_shop_id`, `item_code`, `name`, `category`, `price_rp`, `is_price_reference`, `source_type`, `source_reference`, `observed_on`, `verification_status`, `verified_by`, `verified_at`, `notes` | Unik per kedai dan kode menu. Harga `INT UNSIGNED` positif. Penanda acuan mengikuti definisi C1. Harga promo, paket dan tambahan tidak menjadi acuan. |
| `coffee_shop_photos` | `id`, `coffee_shop_id`, `path`, `alt_text`, `credit`, `sort_order` | Jalur relatif penyimpanan, sumber atau izin foto, dan urutan galeri. Urutan pertama menjadi sampul. |
| `facilities` | `id`, `code`, `name` | Kode unik. Tujuh kode pada rubrik C2 digunakan untuk skoring. Fasilitas tambahan bersifat informatif. |
| `coffee_shop_facilities` | `coffee_shop_id`, `facility_id`, `available`, `source_type`, `source_reference`, `observed_on`, `verification_status`, `verified_by`, `verified_at`, `notes` | Kunci gabungan unik. `1` tersedia, `0` telah dicek dan tidak tersedia, tanpa baris berarti belum diperiksa. Nilai wajib memiliki sumber saat dipakai untuk C2. |
| `coffee_shop_sources` | `id`, `coffee_shop_id`, `source_type`, `source_url`, `source_reference`, `captured_at`, `notes` | Menyimpan sumber Google Places, survei langsung, situs resmi atau sumber publik lain beserta waktu pengambilan. |
| `coffee_shop_syncs` | `id`, `source`, `query`, `started_at`, `finished_at`, `created_count`, `updated_count`, `skipped_count`, `failed_count`, `error_summary` | Catatan setiap sinkronisasi API. Jangan menyimpan API key. |
| `coffee_shop_rating_snapshots` | `id`, `coffee_shop_id`, `provider`, `rating`, `rating_count`, `source_url`, `captured_at`, `is_current` | Riwayat snapshot rating publik. Snapshot terbaru yang sah menjadi C5. Jangan menimpa histori. |
| `audit_logs` | `id`, `user_id`, `action`, `auditable_type`, `auditable_id`, `old_values`, `new_values`, `created_at` | Mencatat login penting, sinkronisasi, perubahan, verifikasi, publikasi, arsip dan penghapusan. Jangan menyimpan rahasia. |
| `reference_points` | `id`, `code`, `name`, `latitude`, `longitude`, `purpose`, `is_current`, `created_by`, `created_at` | Master titik acuan C4. Hanya satu titik penelitian aktif untuk periode survei. Perubahan membuat versi baru dan tidak mengubah histori observasi. |

Gunakan `DECIMAL(9,7)` untuk lintang dan `DECIMAL(10,7)` untuk bujur. Validasi rentang geografis dan cek kecocokan kedai dengan alamat serta wilayah survei. Pengunjung dapat memilih titik di luar wilayah. Hanya kedai dalam wilayah penelitian yang menjadi alternatif.

### Nilai dan bukti pengamatan

| Tabel | Kolom utama | Aturan |
|---|---|---|
| `criteria` | `id`, `code`, `name`, `type`, `unit`, `description` | `code` unik. Isi lima baris melalui seeder. Jenis C1–C5 mengikuti tabel di bawah. |
| `observations` | `id`, `coffee_shop_id`, `version`, `rubric_version`, `observed_on`, `source_type`, `source_reference`, `indicators`, `reference_name`, `reference_latitude`, `reference_longitude`, `rating`, `rating_source`, `rating_recorded_on`, `notes`, `observation_status`, `is_current`, `verified_by`, `verified_at` | Satu observasi aktif per kedai ditandai `is_current=1`, tetapi histori versi lama tetap disimpan. `observation_status` berupa `draft`, `verified` atau `rejected`. `verified_by` mengacu ke admin. |
| `alternative_scores` | `id`, `observation_id`, `criterion_id`, `value`, `evidence`, `source_type`, `verification_status`, `verified_at`, `verified_by` | Unik untuk pasangan observasi dan kriteria. `DECIMAL(14,4)` menampung nilai asli. Hanya nilai `verified` yang boleh dipakai dalam rekomendasi resmi. `evidence` memuat rujukan menu, hasil cek indikator atau sumber rating. |

`indicators` menyimpan objek JSON berisi indikator suasana dan akses dari lembar observasi. Ketersediaan fasilitas berada pada `coffee_shop_facilities`. Nilai `rating` disimpan sebagai `DECIMAL(5,4)` pada rentang 1–5. Hindari penghitungan ulang dari teks deskriptif.

| Kode | Jenis | Sumber yang dipakai untuk menghasilkan `alternative_scores.value` |
|---|---|---|
| C1 | `cost` | Harga positif paling rendah dari `menu_items` dengan `is_price_reference=1` sesuai rubrik |
| C2 | `benefit` | Tujuh indikator fasilitas lengkap dikonversi ke skala 1–5 |
| C3 | `benefit` | Empat indikator suasana lengkap dikonversi ke skala 1–5 |
| C4 | `benefit` | Empat indikator akses: kondisi jalan, penanda masuk, akses drop-off/parkir dan perbandingan jarak ke satu titik acuan tetap, skala 1–5 |
| C5 | `benefit` | Rating publik aktual dengan sumber dan tanggal pengambilan |

Simpan data asal dan perbarui skor turunan dalam satu transaksi. Jika admin mengubah menu, fasilitas, koordinat, rating atau rubrik, batalkan verifikasi nilai yang terdampak. Hitung ulang dari sumbernya dan tandai untuk diperiksa sebelum dipakai lagi. Data yang tidak memenuhi syarat tetap bisa diperbaiki di panel admin.

**Kelayakan rekomendasi** memerlukan kedai `active`, data wilayah dan koordinat terverifikasi, observasi aktif terverifikasi dengan rubrik yang berlaku serta satu nilai sah untuk masing-masing C1–C5. Gunakan `COUNT(DISTINCT criterion_id) = 5` bersama pemeriksaan kode, rentang dan sumber. Kedai aktif yang datanya belum lengkap dapat ditampilkan di Jelajah dengan label “Belum dapat dibandingkan”.

### Prioritas default website

| Tabel | Kolom utama | Aturan |
|---|---|---|
| `criteria_priorities` | `id`, `version`, `criterion_id`, `position`, `is_default`, `published_at`, `published_by` | Satu versi berisi lima baris. Unik per versi dan kriteria serta per versi dan posisi. `is_default` menandai urutan awal website. Pengunjung mengubah urutan hanya pada permintaan aktif. |

Simpan lima baris prioritas dalam satu transaksi. Publikasikan versi secara atomik dengan `published_at` yang sama. Pertahankan versi lama untuk reproduksi; koreksi melalui versi baru. Jika belum ada versi default, admin wajib menetapkan urutan awal.

Bobot ROC dan skor SAW dihitung untuk setiap permintaan sesuai urutan, radius dan kandidat saat itu. Saat merekam bukti, ekspor salinan data masukan terverifikasi dengan versi rubrik, versi prioritas dan tanggal. Gunakan titik uji yang ditetapkan untuk reproduksi.

## 2. Petunjuk mengisi templat CSV

Tiga file website pada `tools/template/` (`kedai.csv`, `menu.csv`, `observasi.csv`) berisi judul kolom dan siap disalin untuk pengumpulan data. `kuesioner.csv` hanya artefak skripsi opsional. Gunakan UTF-8, pemisah koma, titik desimal, tanggal `YYYY-MM-DD`, dan `1` atau `0` untuk indikator. Apit teks yang berisi koma dengan tanda kutip ganda. Saat membuka CSV di Excel, gunakan **Data → From Text/CSV** dan perlakukan kolom kode sebagai teks.

### [Kedai](tools/template/kedai.csv)

- `slug` memakai huruf kecil, angka dan tanda hubung. Gunakan identitas yang sama ketika memperbarui kedai.
- Isi `name`, `district_code`, `address`, `latitude`, `longitude` dari hasil sinkronisasi atau lokasi yang sudah dicek. Simpan `google_place_id` dan `google_maps_url` bila tersedia. Simpan asal nilai pada tabel sumber dan gunakan `verification_status` untuk kelayakan pemeriksaan.
- `description`, `opening_hours`, `seat_count`, `seat_types` melengkapi detail. Kolom yang tidak diketahui dibiarkan kosong. Kedai baru masuk sebagai draf hingga admin menerbitkannya.

### [Menu](tools/template/menu.csv)

- `shop_slug` harus sama dengan `slug` kedai yang sudah ada. `item_code` membedakan varian menu dan ukuran. Lengkapi `name`, `category`, dan `price_rp` dalam rupiah penuh, misalnya `15000`.
- Tandai seluruh minuman yang memenuhi definisi harga acuan dengan `is_price_reference=1`. Menu lain tetap tampil di detail. Jika tidak ada item acuan, nilai C1 belum tersedia.

### [Observasi](tools/template/observasi.csv)

| Kelompok | Kolom yang diisi |
|---|---|
| Identitas | `shop_slug`, `version`, `rubric_version`, `observed_on`, `source_type`, `source_reference`, `notes` |
| C2 | `parking`, `toilet`, `prayer_room`, `wifi`, `power_outlet`, `indoor`, `outdoor` |
| C3 | `comfortable_seating`, `clear_layout`, `scenic_view`, `quiet` |
| C4 | `road_condition`, `entrance_sign`, `dropoff_access`, `reference_name`, `reference_latitude`, `reference_longitude` |
| C5 | `rating`, `rating_source`, `rating_recorded_on` |

Catat sumber observasi terpisah dari sumber rating. Untuk C4, jarak kedai ke titik acuan mengikuti [rubrik aksesibilitas](METODE-ROC-SAW.md). Titik tersebut tetap selama masa survei. Nilai indikator kosong harus dibedakan dari nilai `0` saat impor dan ekspor.

### Prioritas website

Prioritas awal disimpan admin sebagai urutan kode `C1` hingga `C5`. Pengunjung mengubah urutan melalui form rekomendasi. Templat kuesioner tetap tersedia hanya sebagai artefak penelitian opsional dan tidak diperlukan untuk menjalankan website.

## 3. Urutan impor dan pemeriksaan

1. Isi `districts`, `criteria`, `facilities` dan satu titik acuan C4 sebelum sinkronisasi atau input kedai. Siapkan akun admin melalui mekanisme Laravel.
2. Sinkronkan Google Places berdasarkan wilayah, tampilkan pratinjau dan simpan data baru sebagai `draft` dengan `verification_status=pending`. Simpan Place ID dan sumber, bukan API key.
3. Admin memeriksa duplikasi, wilayah, koordinat, nama, jam buka, rating, foto dan URL. Data Google Maps yang tidak tersedia dibiarkan kosong, bukan diisi dengan tebakan.
4. Masukkan hasil survei langsung sebagai versi observasi baru untuk harga, fasilitas, suasana dan akses. Tandai setiap nilai dengan sumber, tanggal dan status verifikasi.
5. Tampilkan pratinjau jumlah baris baru, berubah, tidak berubah dan ditolak. Beri tahu nomor baris, nama kolom dan alasan penolakan sebelum menyimpan perubahan.
6. Gunakan `upsert` berdasarkan `google_place_id` atau `slug`. Sinkronisasi ulang tidak menimpa koreksi survei yang telah diverifikasi tanpa konfirmasi admin. Simpan perubahan sebagai item pratinjau dan catat pada audit log. Arsipkan kedai melalui aksi admin tersendiri.
7. Tinjau kelengkapan dan skor turunan, verifikasi kedai, terbitkan ke publik, lalu tetapkan prioritas default. Kedai belum lengkap tetap dapat tampil di Jelajah dengan label yang jelas.

Urutan migrasi dimulai dari tabel induk sebelum tabel berelasi. Batasi penghapusan induk yang masih menjadi rujukan data survei atau riwayat sumber. Jangan menimpa nilai terverifikasi dengan data perkiraan dari sinkronisasi tanpa persetujuan admin. Pisahkan data contoh dan data penelitian melalui skema pengujian yang dijelaskan di [panduan uji](PENGUJIAN-Gunkid-on-Coff.md).

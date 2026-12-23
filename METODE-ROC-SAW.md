te# Gunkid on Coff — Metode ROC dan SAW

[Rencana utama](RENCANA-Gunkid-on-Coff.md) · [Database dan formulir CSV](DATABASE-Gunkid-on-Coff.md) · [Pengujian](PENGUJIAN-Gunkid-on-Coff.md) · [Simulasi Excel](tools/Validasi-ROC-SAW.xlsx)

## 1. Dasar website

Website membatasi katalog pada coffee shop Kabupaten Gunungkidul yang ditemukan dari Google Places API resmi, sumber publik, dan survei langsung. Lima kriteria dipakai untuk pembobotan ROC, seleksi radius dan pemeringkatan SAW. Admin menetapkan prioritas default; pengunjung dapat menyesuaikan urutan untuk memperoleh rekomendasi pribadi.

**Keputusan implementasi** meliputi definisi satu nilai harga, indikator observasi, skala rating, sumber data, status perkiraan/terverifikasi dan penanganan seri. Data Google Maps menjadi data awal, bukan pengganti survei langsung. Catat versi rubrik, sumber dan tanggal pengamatan.

## 2. Pengukuran setiap alternatif

Satu alternatif $A_i$ mewakili satu lokasi kedai. Kedai berstatus aktif, memiliki koordinat terverifikasi, dan memiliki kelima nilai sah sebelum dapat dibandingkan. Data yang belum diketahui dibiarkan kosong sampai tersedia bukti. Harga nol, rating kosong, atau observasi setengah lengkap membuat kedai belum layak dihitung.

| Kode | Jenis | Operasionalisasi yang diusulkan |
|---|---|---|
| C1 Harga | Cost | Harga terendah dalam rupiah dari minuman kopi reguler satu porsi, tanpa promo, paket atau tambahan. Ambil nilai positif terkecil dari menu yang memenuhi definisi di setiap kedai. Tampilkan juga daftar dan rentang harga menu. |
| C2 Fasilitas | Benefit | Hitung tujuh indikator ketersediaan. Konversi jumlahnya menjadi skor 1–5 menurut tabel di bawah. |
| C3 Suasana | Benefit | Skor 1 ditambah jumlah indikator suasana yang terpenuhi, maksimum 5. |
| C4 Aksesibilitas | Benefit | Skor 1 ditambah jumlah dari empat indikator akses yang terpenuhi, maksimum 5: kondisi jalan, penanda masuk, akses drop-off/parkir dan jarak ke titik acuan tetap. |
| C5 Rating publik | Benefit | Ambil rating agregat aktual 1–5 dari sumber publik yang konsisten, misalnya Google Places. Simpan Place ID/tautan, jumlah ulasan dan tanggal sinkronisasi. Pertahankan angka desimal dari sumber. |

### Sumber dan status data

Data dari Google Places boleh mengisi identitas kedai, alamat, koordinat, tautan Maps, telepon, situs, jam buka, foto/referensi foto, rating, jumlah ulasan dan tingkat harga jika tersedia. Data tersebut disimpan dengan `verification_status=pending` sampai diperiksa admin. Data harga menu, fasilitas, suasana dan akses tidak boleh ditebak dari nama atau foto; isi melalui survei langsung atau sumber yang memiliki bukti.

| Status | Arti | Dipakai dalam rekomendasi |
|---|---|---|
| `pending` | Data belum diperiksa admin | Tidak |
| `verified` | Data telah diperiksa admin dan memenuhi rubrik | Ya |
| `rejected` | Data salah, kedai tutup, duplikat atau di luar wilayah | Tidak |

Sinkronisasi berikutnya tidak boleh menimpa nilai `verified` secara otomatis. Admin harus melihat perbedaan dan memilih perubahan.

### Lembar observasi

Setiap indikator diisi `1` bila terpenuhi dan `0` bila telah diperiksa dan tidak terpenuhi. Kosong berarti belum diperiksa. Lengkapi catatan pendukung, tanggal, dan versi rubrik. Gunakan waktu serta prosedur pengamatan yang sebanding antarkedai.

| Kriteria | Indikator yang dicatat |
|---|---|
| C2 | Area parkir, toilet, tempat ibadah, Wi-Fi, stopkontak, area indoor, area outdoor |
| C3 | Tempat duduk nyaman untuk durasi observasi, tata ruang memberi jalur gerak yang lapang, pemandangan dapat dinikmati dari kursi, percakapan normal terdengar tanpa perlu meninggikan suara |
| C4 | Permukaan jalan menuju lokasi layak dilalui, penanda masuk terlihat dari jalan, akses turun atau masuk parkir mudah dicapai dari jalan, jarak garis lurus ke titik acuan tetap paling banyak 2 km |

| Jumlah fasilitas terkonfirmasi dari 7 | 0–1 | 2–3 | 4–5 | 6 | 7 |
|---|---:|---:|---:|---:|---:|
| Skor C2 | 1 | 2 | 3 | 4 | 5 |

Gunakan satu titik acuan C4 yang ditetapkan admin sebelum survei, direkomendasikan pusat kegiatan Alun-Alun Wonosari. Simpan nama dan koordinatnya sebagai data master dan jangan mengubahnya selama periode survei. Ambang 2 km menjadi rubrik tetap setelah ditetapkan. C2 menilai keberadaan parkir, sedangkan C4 menilai kemudahan masuk atau turun. Nilai C4 tetap ketika pengunjung menggeser pin.

## 3. Prioritas website dan ROC

Admin menyimpan satu urutan default yang berisi setiap kode tepat satu kali, misalnya `C1, C2, C3, C4, C5`. Versi urutan dan waktu penerbitan disimpan agar hasil dapat direproduksi.

Form rekomendasi mengirim `priority[]` berisi kode berurutan. Validasi harus memastikan panjang lima, kode hanya C1–C5, tidak ada duplikasi, dan semua kode tersedia. Pengunjung dapat mengubah urutan default pada permintaan aktif. Urutan tersebut tidak mengubah pengaturan admin atau data kedai.

Templat `tools/template/kuesioner.csv` tetap boleh dipakai untuk kebutuhan skripsi, tetapi bukan dependensi website dan tidak diperlukan untuk menghitung rekomendasi.

## 4. Penyaringan radius dengan Haversine

Validasi lintang pada rentang −90 hingga 90, bujur −180 hingga 180 dan radius positif dalam km. Ubah sudut ke radian. Gunakan jari-jari bumi rata-rata $R=6371$ km. Simbol $\varphi$ menyatakan lintang dan $\lambda$ menyatakan bujur.

$$
a=\sin^2\left(\frac{\varphi_2-\varphi_1}{2}\right)+\cos(\varphi_1)\cos(\varphi_2)\sin^2\left(\frac{\lambda_2-\lambda_1}{2}\right)
$$

$$
d=2R\arcsin\left(\sqrt{\min(1,\max(0,a))}\right)
$$

Sertakan kandidat ketika **jarak asli ≤ radius pilihan**. Bandingkan jarak sebelum pembulatan tampilan. Ubah km ke meter untuk lingkaran Leaflet. Jika himpunan kandidat kosong, kembalikan hasil kosong dan tawarkan perubahan radius atau pin. Dengan satu kandidat sah, semua nilai normalisasi bernilai 1.

## 5. Pembobotan Rank Order Centroid

Untuk posisi $p$ dari $K=5$ kriteria, hitung bobot berikut.

$$
W_p=\frac{1}{K}\sum_{k=p}^{K}\frac{1}{k}
$$

| Posisi | Bobot eksak | Nilai tampilan | Kode pada urutan P1 | Kode pada urutan P2 |
|---:|---:|---:|---|---|
| 1 | 137/300 | 0,456667 | C1 | C4 |
| 2 | 77/300 | 0,256667 | C2 | C3 |
| 3 | 47/300 | 0,156667 | C3 | C5 |
| 4 | 27/300 | 0,090000 | C4 | C2 |
| 5 | 12/300 | 0,040000 | C5 | C1 |

Jumlah eksak seluruh bobot adalah 300/300 = 1. Gunakan bobot posisi untuk kode yang menempatinya, yaitu $w_j=W_{\mathrm{posisi}(C_j)}$. Pada P2 bobot C1 adalah 12/300 dan bobot C4 adalah 137/300. Penjumlahan angka tampilan empat desimal pada Word menghasilkan 1,0001 akibat pembulatan. Implementasi menggunakan rumus penuh dan hanya membulatkan angka untuk ditampilkan.

## 6. Pemeringkatan Simple Additive Weighting

Susun matriks keputusan $X$ dari seluruh kandidat yang lolos dalam satu permintaan. Setiap baris adalah kedai dan setiap kolom adalah C1 sampai C5. Nilai $x_{ij}$ merupakan nilai asli alternatif $i$ pada kriteria $j$. Tentukan pembanding minimum atau maksimum **hanya dari baris tersebut**, sebelum paginasi.

$$
r_{ij}=\begin{cases}
\dfrac{\min_i x_{ij}}{x_{ij}} & \text{untuk C1 (cost)} \\
\dfrac{x_{ij}}{\max_i x_{ij}} & \text{untuk C2 hingga C5 (benefit)}
\end{cases}
$$

$$
V_i=\sum_{j=1}^{5}w_j r_{ij}
$$

Simpan nilai asli, pembanding, hasil normalisasi, kontribusi $w_j r_{ij}$ dan total dalam keluaran perhitungan. Urutkan skor presisi penuh secara menurun. Tampilkan empat angka desimal untuk ringkasan. Untuk skor identik, berikan peringkat bersama dan urutkan baris seri menurut `slug`. Urutan peringkat untuk dua posisi teratas yang seri menjadi 1, 1, 3.

## 7. Contoh hitung manual

Gunakan data simulasi ini untuk memeriksa rumus. Nama dan koordinat berikut hanya untuk pengujian. Titik pengunjung berada di `(-7.9670000, 110.6000000)` dan bujur semua kedai adalah `110.6000000`.

| Kedai | Lintang | Jarak perkiraan | C1 (Rp) | C2 | C3 | C4 | C5 |
|---|---:|---:|---:|---:|---:|---:|---:|
| A | -7.9580068 | 1 km | 20.000 | 3 | 4 | 4 | 4,5 |
| B | -7.9400204 | 3 km | 15.000 | 5 | 4 | 3 | 4,5 |
| C | -7.9130408 | 6 km | 10.000 | 5 | 5 | 5 | 5,0 |

### S1 — Radius 5 km, urutan P1

Hanya A dan B masuk matriks keputusan. Harga minimum Rp15.000. Nilai maksimum C2, C3, C4 dan C5 berturut-turut adalah 5, 4, 4 dan 4,5. Harga Rp10.000 di C tidak ikut menentukan minimum.

| Kedai | C1 | C2 | C3 | C4 | C5 |
|---|---:|---:|---:|---:|---:|
| A | 15.000/20.000 = 0,75 | 3/5 = 0,60 | 4/4 = 1 | 4/4 = 1 | 4,5/4,5 = 1 |
| B | 15.000/15.000 = 1 | 5/5 = 1 | 4/4 = 1 | 3/4 = 0,75 | 4,5/4,5 = 1 |

$$
V_A=\frac{137(0{,}75)+77(0{,}60)+47+27+12}{300}=\frac{4699}{6000}\approx 0{,}7832
$$

$$
V_B=\frac{137+77+47+27(0{,}75)+12}{300}=\frac{391}{400}=0{,}9775
$$

**B berada di peringkat pertama.** Harga lebih rendah dan fasilitas lebih lengkap memberi B keunggulan meskipun A lebih dekat.

### S2 dan S3 — Pengaruh prioritas dan radius

| ID | Radius | Urutan | Skor A | Skor B | Skor C | Peringkat |
|---|---:|---|---:|---:|---:|---|
| S1 | 5 km | P1 | 4699/6000 ≈ 0,7832 | 391/400 = 0,9775 | Di luar | B, A |
| S2 | 5 km | P2 | 477/500 = 0,9540 | 1063/1200 ≈ 0,8858 | Di luar | A, B |
| S3 | 6 km | P1 | 1847/3000 ≈ 0,6157 | 1747/2250 ≈ 0,7764 | 1 | C, B, A |

S2 memakai matriks yang sama dengan S1 dan mengutamakan aksesibilitas. S3 mengikutsertakan C sehingga pembanding berubah menjadi `10000, 5, 5, 5, 5`. Seluruh normalisasi dihitung ulang. Gunakan pecahan eksak atau nilai penuh Excel saat membandingkan dengan aplikasi.

# Dataset awal Gunkid on Coff

Dataset ini berisi delapan contoh kedai untuk pengembangan dan demo website. Dataset **bukan data penelitian final** dan tidak boleh langsung dipakai untuk peringkat SAW.

## Aturan penggunaan

- Semua baris kedai memakai `status=draft` dan `verification_status=pending`.
- Koordinat hanya perkiraan area berdasarkan alamat publik; wajib dicocokkan dengan Google Places sebelum dipakai sebagai marker final.
- Harga pada `menu-awal.csv` adalah contoh/perkiraan, kecuali Roetin yang memiliki kisaran harga dari artikel publik. Semua tetap `pending`.
- Kolom indikator observasi sengaja kosong. Kosong berarti belum diperiksa, bukan tidak tersedia.
- `observasi-awal.csv` memakai titik acuan demo Alun-Alun Wonosari `(-7.966680, 110.602561)`. Koordinat perlu diverifikasi Google Maps sebelum survei resmi.
- Jangan mengubah status ke `verified` hanya karena data muncul di direktori, Grab, Instagram, TikTok atau artikel.
- Sebelum import ke aplikasi, validasi ulang URL, nama, alamat, Place ID, wilayah, koordinat, jam buka, rating, foto dan harga.

## Ringkasan sumber

| Slug | Fakta publik awal | Perkiraan/kosong | Sumber |
|---|---|---|---|
| `sender-coffee-wonosari` | Nama cabang, alamat Jl. Brigjen Katamso No. 60, Gadungsari, Wonosari | Koordinat, jam, kapasitas, fasilitas, menu, rating | [Grab Dine Out](https://dineout.grab.com/id/id/restaurants/sender-coffee-wonosari-gk--6-C6EVAN6EGZK3JX), [Instagram](https://instagram.com/sender.coffee) |
| `kopi-kenangan-wonosari` | Cabang di Ruko Agus Salim, Kepek, Wonosari | Koordinat, jam, kapasitas, fasilitas, menu, rating | [GrabFood](https://food.grab.com/id/id/restaurant/kopi-kenangan-ruko-agus-salim-wonosari-delivery/6-C8BYVNAYCGLZPE), [Instagram](https://www.instagram.com/reel/Db2oPQTvbqw/) |
| `roetin-coffee` | Alamat Trimulyo I, Kepek; jam sekitar 08.00–00.00; kisaran publik Rp15.000–Rp20.000 | Koordinat, kapasitas, fasilitas, menu acuan, rating | [Kompas](https://www.kompas.com/food/read/2023/06/08/140800375/7-cafe-di-wonosari-gunung-kidul-yogyakarta-cocok-untuk-nongkrong), [Ngopi](https://ngopi-ngopi.com/coffee-shop/roetin-coffee-BNAgvs) |
| `pule-coffee-eatery` | Alamat Jl. Mgr. Sugiyo Pranoto No. 23A; jam sekitar 10.00–22.30 | Koordinat, kapasitas, fasilitas, menu, rating | [Ngopi di Mana](https://ngopi.di-mana.com/cafe/pule-coffee-and-eatery), [Instagram](https://www.instagram.com/pulecoffeewno/) |
| `katamata-coffee-roastery` | Alamat Jl. Karangmojo–Wonosari No. 13; jam sekitar 10.00–22.00; aktivitas roastery | Koordinat, kapasitas, fasilitas, menu, rating | [Ngopi di Mana](https://ngopi.di-mana.com/cafe/katamata-coffee-roastery), [Tempatasik](https://tempatasik.id/tempat/10-tempat-ngopi-di-wonosari) |
| `sintas-coffee` | Alamat Kernen, Ngunut, Playen; telepon publik; konsep coffee and tea | Koordinat, jam, kapasitas, fasilitas, menu, rating | [Google Maps short link](https://maps.app.goo.gl/JiTxxHzRTXvpyNmS9), [Haijogja](https://haijogja.com/7-resto-instagramable-di-gunungkidul-yang-rame-dan-ada-live-music) |
| `aroem-gendhis-coffee` | Alamat Jogja–Wonosari KM 5, Plumbon Kidul, Logandeng, Playen; jam sekitar 10.00–21.00 | Koordinat, kapasitas, fasilitas, menu, rating | [GrabFood](https://food.grab.com/id/id/restaurant/aroem-gendhis-coffee-logandeng-delivery/6-C7XXVU5YNCCYRE), [Instagram](https://www.instagram.com/aroemgendhis/) |
| `haes-coffee` | Alamat Jl. KRT Judodiningrat, Seneng, Siraman; jam sekitar 09.00–23.00 | Koordinat, kapasitas, fasilitas, menu, rating | [Instagram](https://www.instagram.com/haes.space/), [Moovit](https://moovitapp.com/index/en/public_transit-Haes_Coffee-Yogyakarta-site_387747268-4384) |

## Field yang wajib diambil saat survei

1. Google Place ID, koordinat presisi dan URL Maps.
2. Nama resmi, alamat lengkap, kapanewon dan status kedai.
3. Jam buka aktual dan nomor kontak.
4. Menu kopi reguler, ukuran, harga normal dan penanda C1.
5. Tujuh fasilitas C2: parkir, toilet, tempat ibadah, Wi-Fi, stopkontak, indoor dan outdoor.
6. Empat indikator C3: tempat duduk, tata ruang, pemandangan dan ketenangan.
7. Empat indikator C4: kondisi jalan, penanda masuk, drop-off/parkir dan jarak ke titik acuan.
8. Rating Google, jumlah ulasan, tanggal pencatatan dan sumber.
9. Foto berizin, catatan observasi dan bukti setiap nilai.

## Status dataset

```text
dataset: sample-data-v0
captured_on: 2026-12-15
purpose: development/demo only
recommendation_eligible: false
```

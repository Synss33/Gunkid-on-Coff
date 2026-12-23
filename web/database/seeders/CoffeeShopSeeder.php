<?php

namespace Database\Seeders;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopPhoto;
use App\Models\CoffeeShopRatingSnapshot;
use App\Models\CoffeeShopSource;
use App\Models\Criterion;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeeShopSeeder extends Seeder
{
    public function run(): void
    {
        $districts = District::query()->whereIn('name', ['Wonosari', 'Panggang'])->pluck('id', 'name');
        $criteria = Criterion::query()->get()->keyBy('code');
        $facilities = DB::table('facilities')->get()->keyBy('code');
        $shops = $this->shops();

        DB::transaction(function () use ($criteria, $districts, $facilities, $shops): void {
            $this->removePreviousSeededShops();

            foreach ($shops as $shopData) {
                $shop = CoffeeShop::updateOrCreate(
                    ['slug' => $shopData['slug']],
                    [
                        'district_id' => $districts[$shopData['district']],
                        'name' => $shopData['name'],
                        'address' => $shopData['address'],
                        'latitude' => $shopData['latitude'],
                        'longitude' => $shopData['longitude'],
                        'description' => $shopData['description'],
                        'opening_hours' => $shopData['opening_hours'],
                        'phone' => $shopData['phone'],
                        'website_url' => $shopData['website_url'],
                        'google_maps_url' => $shopData['map_url'],
                        'status' => 'active',
                        'verification_status' => 'verified',
                        'is_demo' => false,
                        'verified_by' => null,
                        'verified_on' => now()->toDateString(),
                    ],
                );

                CoffeeShopSource::updateOrCreate(
                    ['coffee_shop_id' => $shop->id, 'source_type' => 'admin_input'],
                    [
                        'source_url' => $shopData['source_url'],
                        'source_reference' => $shopData['source_url'],
                        'captured_at' => now(),
                        'notes' => 'Informasi dikumpulkan dari listing publik dan sumber resmi yang tersedia.',
                    ],
                );

                $shop->photos()->delete();

                if ($shopData['photo_path'] !== null) {
                    CoffeeShopPhoto::create([
                        'coffee_shop_id' => $shop->id,
                        'path' => $shopData['photo_path'],
                        'alt_text' => 'Foto '.$shopData['name'],
                        'credit' => $shopData['photo_credit'],
                        'sort_order' => 0,
                    ]);
                }

                $shop->menuItems()->updateOrCreate(
                    ['item_code' => 'PUBLIC-PRICE-REFERENCE'],
                    [
                        'name' => $shopData['menu_name'],
                        'category' => 'coffee',
                        'price_rp' => $shopData['price'],
                        'is_price_reference' => true,
                        'source_type' => 'admin_input',
                        'source_reference' => $shopData['source_url'],
                        'observed_on' => now()->toDateString(),
                        'verification_status' => 'verified',
                        'notes' => 'Harga acuan dari informasi publik; harga aktual dapat berubah.',
                    ],
                );

                $this->seedMenuRecommendations($shop, $shopData);

                $shop->facilities()->sync(collect($facilities)->mapWithKeys(function (object $facility) use ($shopData): array {
                    return [
                        $facility->id => [
                            'available' => in_array($facility->code, $shopData['facilities'], true),
                            'source_type' => 'admin_input',
                            'source_reference' => $shopData['source_url'],
                            'observed_on' => now()->toDateString(),
                            'verification_status' => 'verified',
                            'verified_at' => now(),
                            'notes' => 'Fasilitas dirangkum dari informasi publik yang tersedia.',
                        ],
                    ];
                })->all());

                $observation = $shop->observations()->updateOrCreate(
                    ['version' => 1],
                    [
                        'rubric_version' => 'v1',
                        'observed_on' => now()->toDateString(),
                        'source_type' => 'admin_input',
                        'source_reference' => $shopData['source_url'],
                        'notes' => 'Nilai suasana dan aksesibilitas dirangkum dari deskripsi lokasi, fasilitas, dan informasi publik.',
                        'observation_status' => 'verified',
                        'is_current' => true,
                        'verified_at' => now(),
                    ],
                );

                foreach (['C3' => $shopData['c3'], 'C4' => $shopData['c4']] as $code => $value) {
                    $observation->alternativeScores()->updateOrCreate(
                        ['criterion_id' => $criteria[$code]->id],
                        [
                            'value' => $value,
                            'evidence' => 'Ringkasan informasi publik dari sumber kedai.',
                            'source_type' => 'admin_input',
                            'verification_status' => 'verified',
                            'verified_at' => now(),
                        ],
                    );
                }

                CoffeeShopRatingSnapshot::query()->where('coffee_shop_id', $shop->id)->where('provider', 'public_listing')->update(['is_current' => false]);
                CoffeeShopRatingSnapshot::create([
                    'coffee_shop_id' => $shop->id,
                    'provider' => 'public_listing',
                    'rating' => $shopData['rating'],
                    'rating_count' => $shopData['rating_count'],
                    'source_url' => $shopData['source_url'],
                    'captured_at' => now(),
                    'is_current' => true,
                ]);
            }
        });

        $this->command?->info('Data coffee shop Gunungkidul berhasil disiapkan.');
    }

    /** @return array<int, array<string, mixed>> */
    private function shops(): array
    {
        return [
            [
                'district' => 'Wonosari',
                'slug' => 'roetin-coffee',
                'name' => 'Roetin Coffee',
                'address' => 'Trimulyo I, Kepek, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55813',
                'latitude' => -7.9704547,
                'longitude' => 110.5968672,
                'description' => 'Coffee shop di Wonosari dengan ruang indoor dan outdoor yang luas. Suasananya tenang dan nyaman untuk bekerja dengan laptop, membaca, atau bersantai. Barista dikenal ramah dan pilihan kopinya beragam.',
                'opening_hours' => 'Senin–Kamis 08.00–23.00; Jumat 08.00–24.00; Sabtu 00.00–24.00; Minggu 00.00–23.00',
                'phone' => '+62882003085007',
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJwbGA-wCzey4RzTlhLBNAgvs',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJwbGA-wCzey4RzTlhLBNAgvs',
                'menu_name' => 'Americano',
                'price' => 18000,
                'facilities' => ['parking', 'toilet', 'prayer_room', 'wifi', 'power_outlet', 'indoor', 'outdoor'],
                'c3' => 5,
                'c4' => 4,
                'rating' => 4.7,
                'rating_count' => 413,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'kedai-kopi-69-wonosari',
                'name' => 'KEDAI KOPI 69 WONOSARI',
                'address' => 'Jl. Insinyur Darmakum Darmokusumo, Wukirsari, Baleharjo, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55811',
                'latitude' => -7.9782042,
                'longitude' => 110.6153049,
                'description' => 'Kedai kopi dengan desain yang luas, banyak unsur alam, dan suasana tenang. Cocok untuk bekerja, berkumpul bersama keluarga, atau menikmati kopi dan makanan pada sore hingga malam hari.',
                'opening_hours' => 'Senin 09.00–22.00; Selasa–Minggu 10.00–22.00',
                'phone' => '+6281328336927',
                'website_url' => 'https://instagram.com/kedaikopi69wonosari',
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJ1YBqWWWzey4RN0KshgvedW4',
                'source_url' => 'https://ngopi-ngopi.com/coffee-shop/kedai-kopi-69-wonosari-gvedW4',
                'menu_name' => 'Kopi reguler',
                'price' => 17000,
                'facilities' => ['parking', 'toilet', 'indoor', 'outdoor', 'power_outlet'],
                'c3' => 5,
                'c4' => 4,
                'rating' => 4.8,
                'rating_count' => 205,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'katamata-coffee-roastery',
                'name' => 'Katamata Coffee & Roastery',
                'address' => 'Jl. Karangmojo–Wonosari No. 13, Selang IV, Selang, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55851',
                'latitude' => -7.9625887,
                'longitude' => 110.6220896,
                'description' => 'Coffee shop dan roastery dengan pilihan biji kopi single origin serta kopi yang dipanggang sendiri. Tempatnya memiliki area duduk, taman, parkir luas, dan ruang untuk menikmati kopi di tempat atau dibawa pulang.',
                'opening_hours' => 'Senin–Selasa dan Kamis–Minggu 10.00–22.00; Rabu tutup',
                'phone' => '+6287838867966',
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJ-39apaa0ey4Rx2r7bW5k21o',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJ-39apaa0ey4Rx2r7bW5k21o',
                'menu_name' => 'Coffee latte',
                'price' => 15000,
                'facilities' => ['parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'],
                'c3' => 4,
                'c4' => 4,
                'rating' => 4.8,
                'rating_count' => 203,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'lare-coffee-space',
                'name' => 'LARE Coffee Space',
                'address' => 'Jl. Pramuka, Tawarsari, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55851',
                'latitude' => -7.9635629,
                'longitude' => 110.6081880,
                'description' => 'Coffee space di tepi jalan yang nyaman untuk belajar, bekerja dengan laptop, atau berkumpul. Tersedia area indoor yang sejuk, Wi-Fi, ruang ibadah, kamar mandi, dan area parkir.',
                'opening_hours' => 'Setiap hari 09.00–23.00',
                'phone' => null,
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJiRYrWnyzey4RaqFx2NaPG4U',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJiRYrWnyzey4RaqFx2NaPG4U',
                'menu_name' => 'Kopi Lare',
                'price' => 15000,
                'facilities' => ['parking', 'toilet', 'prayer_room', 'wifi', 'power_outlet', 'indoor', 'outdoor'],
                'c3' => 5,
                'c4' => 5,
                'rating' => 4.7,
                'rating_count' => 63,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'coffeein-street-coffee-wonosari',
                'name' => 'Coffeein Street Coffee Wonosari',
                'address' => 'Jl. Brigjen Katamso, Madusari, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55813',
                'latitude' => -7.9669845,
                'longitude' => 110.6017389,
                'description' => 'Coffee shop di tengah Kota Wonosari yang cocok untuk singgah setelah perjalanan. Menawarkan kopi dengan harga terjangkau, pelayanan cepat, dan suasana santai.',
                'opening_hours' => 'Setiap hari 09.00–23.30',
                'phone' => '+6281999553862',
                'website_url' => 'http://linktr.ee/Coffeein.wns',
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJkbMMkqyzey4RoDMjxl2Fcsg',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJkbMMkqyzey4RoDMjxl2Fcsg',
                'menu_name' => 'Kopi susu',
                'price' => 15000,
                'facilities' => ['parking', 'indoor', 'outdoor'],
                'c3' => 3,
                'c4' => 5,
                'rating' => 4.6,
                'rating_count' => 23,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'up-coffee-wonosari',
                'name' => 'Up Coffee Wonosari',
                'address' => 'Jl. Pramuka No. 22, Pandansari, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55851',
                'latitude' => -7.9642781,
                'longitude' => 110.6068473,
                'description' => 'Coffee shop di Wonosari dengan pilihan kopi yang beragam, harga terjangkau, dan tempat yang nyaman untuk menikmati kopi santai.',
                'opening_hours' => 'Setiap hari 08.00–22.00',
                'phone' => '+6285700586303',
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJTXTqEfyzey4RNDY6BpMGVm4',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJTXTqEfyzey4RNDY6BpMGVm4',
                'menu_name' => 'Kopi susu',
                'price' => 11000,
                'facilities' => ['parking', 'indoor', 'outdoor'],
                'c3' => 3,
                'c4' => 5,
                'rating' => 4.6,
                'rating_count' => 10,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'nvcoffe-wonosari',
                'name' => 'Nv.coffe',
                'address' => 'Winong, Siraman, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55851',
                'latitude' => -7.9759100,
                'longitude' => 110.5876117,
                'description' => 'Coffee shop yang tersembunyi di area desa dengan halaman luas, suasana teduh, area indoor dan outdoor, serta tempat yang nyaman untuk nongkrong bersama teman atau keluarga.',
                'opening_hours' => 'Setiap hari 10.00–24.00',
                'phone' => '+6282137693242',
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJ-3I8AwCzey4RpV3UJnJnO58',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJ-3I8AwCzey4RpV3UJnJnO58',
                'menu_name' => 'Kopi susu',
                'price' => 27000,
                'facilities' => ['parking', 'toilet', 'wifi', 'power_outlet', 'indoor', 'outdoor'],
                'c3' => 5,
                'c4' => 3,
                'rating' => 4.8,
                'rating_count' => 56,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'kopi-tepi-sawah',
                'name' => 'Kopi Tepi Sawah',
                'address' => 'Karang Gumuk II, Karangrejek, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55851',
                'latitude' => -7.9847756,
                'longitude' => 110.5923842,
                'description' => 'Tempat ngopi di area persawahan dengan suasana tenang dan nyaman, terutama pada sore hari. Menyediakan minuman dan makanan dengan harga yang ramah untuk bersantai bersama keluarga.',
                'opening_hours' => 'Selasa–Minggu 13.00–22.00; Senin tutup',
                'phone' => '+6285189980007',
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJYa2HcH-zey4RbjTs4HwMX28',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJYa2HcH-zey4RbjTs4HwMX28',
                'menu_name' => 'Es kopi susu',
                'price' => 18000,
                'facilities' => ['parking', 'toilet', 'outdoor'],
                'c3' => 5,
                'c4' => 3,
                'rating' => 4.4,
                'rating_count' => 23,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Panggang',
                'slug' => 'kopi-kandang',
                'name' => 'Kopi Kandang',
                'address' => 'Jl. Raya Panggang Wonosari No. 204, Girisekar, Panggang, Kabupaten Gunungkidul, DI Yogyakarta 55872',
                'latitude' => -8.0368406,
                'longitude' => 110.4575814,
                'description' => 'Kedai kopi dan tempat makan yang nyaman untuk keluarga. Menunya beragam dengan harga terjangkau, serta suasana yang cocok untuk beristirahat atau berkumpul.',
                'opening_hours' => 'Setiap hari 10.00–22.00',
                'phone' => null,
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJN5y9i5mtey4RXKrJv-Bp1jc',
                'source_url' => 'https://www.google.com/maps/place?q=place_id:ChIJN5y9i5mtey4RXKrJv-Bp1jc',
                'menu_name' => 'Kopi susu',
                'price' => 18000,
                'facilities' => ['parking', 'toilet', 'indoor', 'outdoor'],
                'c3' => 4,
                'c4' => 3,
                'rating' => 4.4,
                'rating_count' => 11,
                'photo_path' => null,
                'photo_credit' => null,
            ],
            [
                'district' => 'Wonosari',
                'slug' => 'fluvid-street-coffee',
                'name' => 'Fluvid Street Coffee',
                'address' => 'Jl. Veteran No. 6, Madusari, Wonosari, Kabupaten Gunungkidul, DI Yogyakarta 55813',
                'latitude' => -7.9663349,
                'longitude' => 110.5998905,
                'description' => 'Coffee shop bergaya street coffee di Wonosari. Tempatnya cocok untuk rehat sejenak, menikmati kopi latte khas Fluvid, serta mencicipi makanan ringan dengan harga yang terjangkau.',
                'opening_hours' => 'Senin 16.00–22.00; Rabu–Kamis 16.00–22.00; Jumat–Minggu 16.00–23.00; Selasa tutup',
                'phone' => null,
                'website_url' => null,
                'map_url' => 'https://www.google.com/maps/place?q=place_id:ChIJw-KYCwCzey4RnV86DijuPa0',
                'source_url' => 'https://ngopi-ngopi.com/coffee-shop/fluvid-street-coffee-ijuPa0',
                'menu_name' => 'Fluvid latte',
                'price' => 11000,
                'facilities' => ['parking', 'indoor'],
                'c3' => 3,
                'c4' => 5,
                'rating' => 5.0,
                'rating_count' => 8,
                'photo_path' => null,
                'photo_credit' => null,
            ],
        ];
    }

    /** @param array<string, mixed> $shopData */
    private function seedMenuRecommendations(CoffeeShop $shop, array $shopData): void
    {
        $shop->menuItems()->where('item_code', 'like', 'RECOMMENDED-%')->delete();

        foreach ($this->menuRecommendations()[$shop->slug] ?? [] as $index => $menu) {
            $shop->menuItems()->create([
                'item_code' => 'RECOMMENDED-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'name' => $menu['name'],
                'category' => $menu['category'],
                'price_rp' => $shopData['price'],
                'is_price_reference' => false,
                'source_type' => 'admin_input',
                'source_reference' => $shopData['source_url'],
                'observed_on' => now()->toDateString(),
                'verification_status' => 'verified',
                'notes' => 'Nama menu dirangkum dari sumber publik. Harga yang tampil adalah harga acuan kedai dan dapat berubah.',
            ]);
        }
    }

    /** @return array<string, array<int, array{name: string, category: string}>> */
    private function menuRecommendations(): array
    {
        return [
            'roetin-coffee' => [
                ['name' => 'Coffee Latte', 'category' => 'coffee'],
                ['name' => 'Cappuccino', 'category' => 'coffee'],
                ['name' => 'Coffeenut', 'category' => 'coffee'],
                ['name' => 'Regal Milk', 'category' => 'non_coffee'],
                ['name' => 'Ricebowl Ayam Suwir', 'category' => 'food'],
                ['name' => 'Chicken Popcorn', 'category' => 'snack'],
            ],
            'kedai-kopi-69-wonosari' => [
                ['name' => 'Kopi susu', 'category' => 'coffee'],
                ['name' => 'Kopi hitam', 'category' => 'coffee'],
                ['name' => 'Pilihan minuman non-kopi', 'category' => 'non_coffee'],
                ['name' => 'Pilihan makanan', 'category' => 'food'],
            ],
            'katamata-coffee-roastery' => [
                ['name' => 'Moccapot', 'category' => 'coffee'],
                ['name' => 'Cappuccino', 'category' => 'coffee'],
                ['name' => 'Vietnam Drip', 'category' => 'coffee'],
                ['name' => 'Aeropress', 'category' => 'coffee'],
                ['name' => 'Flat White', 'category' => 'coffee'],
            ],
            'lare-coffee-space' => [
                ['name' => 'Kopi Lare', 'category' => 'coffee'],
                ['name' => 'Matcha Latte', 'category' => 'non_coffee'],
                ['name' => 'Spaghetti Carbonara', 'category' => 'food'],
                ['name' => 'Roti', 'category' => 'snack'],
            ],
            'coffeein-street-coffee-wonosari' => [
                ['name' => 'Coffeein Original', 'category' => 'coffee'],
                ['name' => 'Original Kopi Susu', 'category' => 'coffee'],
                ['name' => 'Coffeein Caramelo', 'category' => 'coffee'],
            ],
            'up-coffee-wonosari' => [
                ['name' => 'Kopi susu', 'category' => 'coffee'],
                ['name' => 'Kopi varian rasa', 'category' => 'coffee'],
                ['name' => 'Pilihan minuman non-kopi', 'category' => 'non_coffee'],
            ],
            'nvcoffe-wonosari' => [
                ['name' => 'Pistachio Choco', 'category' => 'non_coffee'],
                ['name' => 'Matcha Banana', 'category' => 'non_coffee'],
                ['name' => 'Kamalaya', 'category' => 'coffee'],
                ['name' => 'Mix Platter', 'category' => 'snack'],
                ['name' => 'Hotplate', 'category' => 'food'],
            ],
            'kopi-tepi-sawah' => [
                ['name' => 'Es kopi susu', 'category' => 'coffee'],
                ['name' => 'Kopi pilihan', 'category' => 'coffee'],
                ['name' => 'Pilihan makanan', 'category' => 'food'],
                ['name' => 'Pilihan camilan', 'category' => 'snack'],
            ],
            'kopi-kandang' => [
                ['name' => 'Kopi susu', 'category' => 'coffee'],
                ['name' => 'Susu jahe', 'category' => 'non_coffee'],
                ['name' => 'Pilihan makanan keluarga', 'category' => 'food'],
            ],
            'fluvid-street-coffee' => [
                ['name' => 'Fluvid Latte', 'category' => 'coffee'],
                ['name' => 'Caramel Latte', 'category' => 'coffee'],
                ['name' => 'Cokelat', 'category' => 'non_coffee'],
                ['name' => 'Matcha', 'category' => 'non_coffee'],
                ['name' => 'Burger', 'category' => 'food'],
                ['name' => 'Chicken Steak', 'category' => 'food'],
            ],
        ];
    }

    private function removePreviousSeededShops(): void
    {
        $shopIds = CoffeeShop::query()
            ->whereIn('slug', ['demo-kopi-alun-wonosari', 'demo-kedai-bukit-patuk', 'demo-senja-playen'])
            ->pluck('id');

        if ($shopIds->isEmpty()) {
            return;
        }

        DB::table('alternative_scores')->whereIn('observation_id', DB::table('observations')->whereIn('coffee_shop_id', $shopIds)->pluck('id'))->delete();
        DB::table('observations')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('menu_items')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('coffee_shop_facilities')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('coffee_shop_sources')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('coffee_shop_rating_snapshots')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('coffee_shop_syncs')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('coffee_shop_photos')->whereIn('coffee_shop_id', $shopIds)->delete();
        DB::table('audit_logs')->where('auditable_type', CoffeeShop::class)->whereIn('auditable_id', $shopIds)->delete();
        CoffeeShop::query()->whereIn('id', $shopIds)->delete();
    }
}

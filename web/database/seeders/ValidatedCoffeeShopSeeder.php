<?php

namespace Database\Seeders;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopPhoto;
use App\Models\CoffeeShopSource;
use App\Models\District;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ValidatedCoffeeShopSeeder extends Seeder
{
    public function run(): void
    {
        $districts = District::query()->whereIn('name', ['Wonosari', 'Playen', 'Semanu'])->pluck('id', 'name');
        $facilities = DB::table('facilities')->get()->keyBy('code');
        $shops = $this->shops();

        DB::transaction(function () use ($districts, $facilities, $shops): void {
            $this->archiveReplacedSeededShops();

            foreach ($shops as $shopData) {
                $shop = CoffeeShop::query()->updateOrCreate(
                    ['slug' => $shopData['slug']],
                    [
                        'district_id' => $districts[$shopData['district']],
                        'name' => $shopData['name'],
                        'address' => $shopData['address'],
                        'latitude' => null,
                        'longitude' => null,
                        'description' => $shopData['description'],
                        'opening_hours' => $shopData['opening_hours'],
                        'phone' => null,
                        'website_url' => $shopData['instagram'],
                        'google_maps_url' => null,
                        'status' => 'active',
                        'verification_status' => 'verified',
                        'is_demo' => false,
                        'verified_by' => null,
                        'verified_on' => '2026-12-24',
                    ],
                );

                if ($shop->wasRecentlyCreated === false) {
                    $shop->sources()->where('source_type', 'admin_input')->delete();
                }

                CoffeeShopSource::query()->updateOrCreate(
                    ['coffee_shop_id' => $shop->id, 'source_type' => 'direct_survey'],
                    [
                        'source_url' => null,
                        'source_reference' => 'DATA COFFEE SHOP.xlsx',
                        'captured_at' => $shopData['captured_at'],
                        'notes' => 'Data kedai dan fasilitas dari survei langsung; listing tervalidasi.',
                    ],
                );

                $this->syncPhotos($shop, $shopData);
                $this->syncFacilities($shop, $facilities->all(), $shopData);
                $this->syncMenu($shop, $shopData);
                $this->syncRating($shop, $shopData);
                $this->removeSeededObservations($shop);
            }
        });

        $this->command?->info('12 kedai tervalidasi berhasil disiapkan.');
    }

    /** @return array<int, array<string, mixed>> */
    private function shops(): array
    {
        $survey = 'DATA COFFEE SHOP.xlsx';

        return [
            ['slug' => 'kopi-kenangan-wonosari', 'name' => 'KOPI KENANGAN', 'district' => 'Wonosari', 'address' => 'Jl. KH Agus Salim No.66, Kepek I, Kepek, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '24 JAM', 'instagram' => 'https://instagram.com/kopikenangan.id', 'price' => 17000, 'menu_name' => 'Americano', 'menu_source' => 'DATA COFFEE SHOP.xlsx; foto menu Kenangan.jpeg', 'rating' => 4.7, 'captured_at' => '2026-12-19 17:09:36', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas dan nongkrong ramai. Akses: sangat mudah di jalan utama. Rentang harga survei Rp19.000–Rp47.000; harga Americano pada foto menu Rp17.000 (regular), Rp21.000 (large), dan Rp28.000 (jumbo).', 'survey_source' => $survey, 'photo_files' => ['foto cafe/cafe kenangan.jpeg', 'menu/Kenangan.jpeg']],
            ['slug' => 'sender-coffee-patras-personal-space', 'name' => "Sender Coffee // Patra's Personal Space", 'district' => 'Wonosari', 'address' => 'Jl. Brigjen Katamso No.60, Gadungsari, Wonosari, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '24 Jam', 'instagram' => 'https://instagram.com/sender.coffee', 'price' => 19000, 'menu_name' => 'Americano (house blend)', 'menu_source' => 'Foto menu sender-coffee-menu-9.jpg; Americano house blend Rp19.000', 'rating' => 4.9, 'captured_at' => '2026-12-19 19:10:35', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, dan estetik/fotoable. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'nitik-coffee', 'name' => 'Nitik Coffee', 'district' => 'Semanu', 'address' => 'Sebelah Barat Soshotnag, RT.007/008, Nitikan barat, Kec. Semanu, Gunungkidul', 'opening_hours' => '09:00-22:00 WIB', 'instagram' => 'https://instagram.com/nitikcoffee', 'price' => 16000, 'menu_name' => 'Espresso (hot)', 'menu_source' => 'Foto menu nitik-coffee-menu-1.jpg', 'rating' => 4.9, 'captured_at' => '2026-12-19 21:00:20', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'gogik-manu', 'name' => 'GOGIK & MANU', 'district' => 'Wonosari', 'address' => 'Jl. Karangmojo - Wonosari, Tawarsari, Wonosari, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '07:30-23:00 WIB', 'instagram' => 'https://instagram.com/gogikmanu', 'price' => 20000, 'menu_name' => 'Black Coffee (hot/cold)', 'menu_source' => 'Foto menu gogik-manu-menu-1.jpg', 'rating' => 5.0, 'captured_at' => '2026-12-19 21:09:23', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'indoor', 'outdoor'], 'description' => 'Suasana utama: nongkrong ramai, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'warung-hl-kopilanbrongkos', 'name' => 'Warung HL KopilanBrongkos', 'district' => 'Wonosari', 'address' => 'Jl. Ringinsari, Ringinsari, Wonosari, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '09:00-22:00 WIB', 'instagram' => 'https://instagram.com/warung.hl', 'price' => 10000, 'menu_name' => 'True Brew (manual brew)', 'menu_source' => 'Foto menu warung-hl-menu-1.jpg', 'rating' => 4.7, 'captured_at' => '2026-12-19 21:53:14', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, estetik/fotoable, dan ramah keluarga. Akses: ada tanjakan/kelokan/jalan sempit, perlu panduan khusus.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'nvcoffe-wonosari', 'name' => 'NV.COFFEE', 'district' => 'Wonosari', 'address' => 'Winong, RT.004/008, Winong, Siraman, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '10:00-00:00 WIB', 'instagram' => 'https://instagram.com/nv.coffee_space', 'price' => 13000, 'menu_name' => 'Espresso blend/Arabica', 'menu_source' => 'Foto menu nv-coffee-menu-1.jpg', 'rating' => 4.8, 'captured_at' => '2026-12-20 09:42:21', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: ada tanjakan/kelokan/jalan sempit, perlu panduan khusus.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'semesta-coffee', 'name' => 'SEMESTA COFFEE', 'district' => 'Wonosari', 'address' => 'Jl. Taman Bakti, Jeruksari, Wonosari, Kec. Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '09:00-23:00 WIB', 'instagram' => 'https://instagram.com/semesta.coffeeservice', 'price' => 8000, 'menu_name' => 'Kopi Tubruk', 'menu_source' => 'Foto menu semesta-coffee-menu-1.jpg', 'rating' => 4.5, 'captured_at' => '2026-12-20 09:47:51', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'aroem-gendhis-coffee', 'name' => 'Aroem Gendhis Coffee', 'district' => 'Playen', 'address' => 'Jl. Jogja-Wonosari No.Km 5, Plumbon Kidul, Logandeng, Kec. Playen, Kabupaten Gunungkidul', 'opening_hours' => '09:00-23:00 WIB', 'instagram' => 'https://instagram.com/aroemgendhis', 'price' => 16000, 'menu_name' => 'Americano', 'menu_source' => 'Foto menu aroem-gendhis-menu-2.jpg', 'rating' => 4.7, 'captured_at' => '2026-12-20 09:58:39', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'sintas-coffee', 'name' => 'Sintas Coffee', 'district' => 'Playen', 'address' => 'Karnen, RT.005/003, Karnen, Ngunut, Kec. Playen, Kabupaten Gunungkidul', 'opening_hours' => '11:00-22:00 WIB', 'instagram' => 'https://instagram.com/Sintascoffee.id', 'price' => 14000, 'menu_name' => 'Americano (hot)', 'menu_source' => 'Foto menu sintas-coffee-menu-1.jpg', 'rating' => 4.9, 'captured_at' => '2026-12-20 10:36:31', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: cukup mudah.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'roetin-coffee', 'name' => 'Roetin Coffee', 'district' => 'Wonosari', 'address' => 'Trimulyo I, Kepek, Wonosari, Kec.Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '09:00-23:00 WIB', 'instagram' => 'https://instagram.com/roetin.coffee', 'price' => 20000, 'menu_name' => 'Black (hot/cold)', 'menu_source' => 'Foto menu roetin-coffee-menu-1.jpg', 'rating' => 4.7, 'captured_at' => '2026-12-20 18:32:00', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'mrikiniki-coffee', 'name' => 'Mrikiniki Coffee', 'district' => 'Wonosari', 'address' => 'Jl. Kenanga, Purbosari, Wonosari, Kec.Wonosari, Kabupaten Gunungkidul', 'opening_hours' => '08:00-00:00 WIB', 'instagram' => 'https://instagram.com/mrikinikicoffee', 'price' => 18000, 'menu_name' => 'Americano (hot)', 'menu_source' => 'Foto menu mrikiniki-coffee-menu-1.jpg', 'rating' => 4.4, 'captured_at' => '2026-12-20 18:53:05', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: tenang untuk WFC/tugas, nongkrong ramai, pemandangan alam/senja, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
            ['slug' => 'dings-coffee', 'name' => 'Ding’s Coffee', 'district' => 'Playen', 'address' => 'Jl.Wonosari-jogja KM 1, Siyono, Kec. Playen, Kabupaten Gunungkidul', 'opening_hours' => '10:00-22:00 WIB', 'instagram' => 'https://instagram.com/dingscoffee', 'price' => 12000, 'menu_name' => 'Espresso', 'menu_source' => 'Foto menu dings-coffee-menu-1.jpg', 'rating' => 4.2, 'captured_at' => '2026-12-20 19:09:35', 'facilities' => ['wifi', 'power_outlet', 'parking', 'toilet', 'prayer_room', 'indoor', 'outdoor'], 'description' => 'Suasana utama: nongkrong ramai, estetik/fotoable, dan ramah keluarga. Akses: sangat mudah di jalan utama.', 'survey_source' => $survey, 'photo_files' => []],
        ];
    }

    /** @param array<string, mixed> $shopData */
    private function syncPhotos(CoffeeShop $shop, array $shopData): void
    {
        $shop->photos()->delete();

        foreach ($shopData['photo_files'] as $index => $file) {
            $sourcePath = base_path('../foto validasi cafe/'.$file);
            if (! is_file($sourcePath)) {
                continue;
            }

            $path = 'coffee-shops/'.$shop->slug.'/'.Str::slug(pathinfo($file, PATHINFO_FILENAME)).'.'.pathinfo($file, PATHINFO_EXTENSION);
            Storage::disk('public')->put($path, file_get_contents($sourcePath));
            CoffeeShopPhoto::query()->create([
                'coffee_shop_id' => $shop->id,
                'path' => $path,
                'alt_text' => ($index === 0 ? 'Suasana ' : 'Menu ').$shop->name,
                'credit' => 'Foto validasi cafe',
                'sort_order' => $index,
            ]);
        }
    }

    /** @param array<int, object> $facilities @param array<string, mixed> $shopData */
    private function syncFacilities(CoffeeShop $shop, array $facilities, array $shopData): void
    {
        $pivotData = [];
        foreach ($facilities as $facility) {
            $pivotData[$facility->id] = [
                'available' => in_array($facility->code, $shopData['facilities'], true),
                'source_type' => 'direct_survey',
                'source_reference' => $shopData['survey_source'],
                'observed_on' => substr($shopData['captured_at'], 0, 10),
                'verification_status' => 'verified',
                'verified_at' => now(),
                'notes' => 'Jawaban survei pada DATA COFFEE SHOP.xlsx.',
            ];
        }
        $shop->facilities()->sync($pivotData);
    }

    /** @param array<string, mixed> $shopData */
    private function syncMenu(CoffeeShop $shop, array $shopData): void
    {
        $shop->menuItems()->where('item_code', 'PUBLIC-PRICE-REFERENCE')->delete();
        $shop->menuItems()->where('item_code', 'like', 'RECOMMENDED-%')->delete();
        $shop->menuItems()->updateOrCreate(['item_code' => 'VALIDATED-PRICE-REFERENCE'], [
            'name' => $shopData['menu_name'],
            'category' => 'coffee',
            'price_rp' => $shopData['price'],
            'is_price_reference' => true,
            'source_type' => 'direct_survey',
            'source_reference' => $shopData['menu_source'],
            'observed_on' => substr($shopData['captured_at'], 0, 10),
            'verification_status' => 'verified',
            'verified_at' => now(),
            'notes' => 'Harga kopi referensi dari foto menu atau hasil survei; harga aktual dapat berubah.',
        ]);
    }

    /** @param array<string, mixed> $shopData */
    private function syncRating(CoffeeShop $shop, array $shopData): void
    {
        $existingSnapshot = $shop->ratingSnapshots()->where('provider', 'survey')->latest('id')->first();
        $shop->ratingSnapshots()->where('is_current', true)->update(['is_current' => false]);
        $shop->ratingSnapshots()->updateOrCreate(
            ['id' => $existingSnapshot?->id],
            [
                'provider' => 'survey',
                'rating' => $shopData['rating'],
                'rating_count' => null,
                'source_url' => null,
                'captured_at' => $shopData['captured_at'],
                'is_current' => true,
            ],
        );
    }

    private function removeSeededObservations(CoffeeShop $shop): void
    {
        $observationIds = $shop->observations()->where('source_type', 'admin_input')->where('is_current', true)->pluck('id');
        if ($observationIds->isEmpty()) {
            return;
        }

        $shop->observations()->whereIn('id', $observationIds)->update(['is_current' => false]);
    }

    private function archiveReplacedSeededShops(): void
    {
        CoffeeShop::query()
            ->whereIn('slug', [
                'kedai-kopi-69-wonosari', 'katamata-coffee-roastery', 'lare-coffee-space',
                'coffeein-street-coffee-wonosari', 'up-coffee-wonosari', 'kopi-tepi-sawah',
                'kopi-kandang', 'fluvid-street-coffee',
            ])
            ->update(['status' => 'archived', 'verification_status' => 'rejected']);
    }
}

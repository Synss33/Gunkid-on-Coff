<x-public-layout title="Cari rekomendasi">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">← Kembali ke beranda</a>
        <p class="mt-8 text-sm font-semibold uppercase tracking-widest text-leaf-700">Rekomendasi personal</p>
        <h1 class="mt-3 font-display text-4xl sm:text-5xl">Cari tempat ngopi yang paling sesuai.</h1>
        <p class="mt-5 max-w-2xl leading-7 text-text-secondary">Pilih kebutuhanmu. Kami mencarikan kedai yang paling sesuai tanpa perlu mengurutkan kriteria.</p>
    </div>
    <form method="POST" action="{{ route('recommendations.store') }}" class="mx-auto mt-10 max-w-3xl space-y-8" data-recommendation-form>
        @csrf
        <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="location-heading">
            <h2 id="location-heading" class="font-display text-2xl sm:col-span-2">Lokasi dan cakupan</h2>
            <div><label for="latitude" class="mb-2 block text-sm font-semibold">Lintang</label><input id="latitude" name="latitude" value="{{ old('latitude', '-7.9670000') }}" required type="number" step="any" min="-90" max="90" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">@error('latitude')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror</div>
            <div><label for="longitude" class="mb-2 block text-sm font-semibold">Bujur</label><input id="longitude" name="longitude" value="{{ old('longitude', '110.6000000') }}" required type="number" step="any" min="-180" max="180" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">@error('longitude')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror</div>
            <div><label for="radius" class="mb-2 block text-sm font-semibold">Radius (km)</label><input id="radius" name="radius" value="{{ old('radius', '10') }}" required type="number" step="0.1" min="0.1" max="100" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">@error('radius')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror</div>
            <div class="flex flex-wrap items-end gap-3 sm:col-span-2"><button type="button" data-use-location class="min-h-11 rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700 hover:bg-cream-200">Gunakan lokasi saya</button><p data-location-status class="text-sm text-text-secondary" role="status">Anda juga dapat mengubah pin langsung pada peta.</p></div>
            <div id="recommendation-map" class="h-72 rounded-xl border border-border bg-cream-200 sm:col-span-2" data-location-map data-latitude-input="latitude" data-longitude-input="longitude" data-radius-input="radius" aria-label="Peta pemilihan lokasi"></div>
            <p class="text-xs leading-5 text-text-secondary sm:col-span-2">Peta menggunakan OpenStreetMap. Jika GPS ditolak atau peta gagal dimuat, masukkan koordinat secara manual. Koordinat pengunjung tidak disimpan.</p>
        </section>
        <section class="grid gap-6 rounded-[20px] border border-border bg-cream-100 p-6 sm:p-8" aria-labelledby="needs-heading">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-terracotta-600">Sesuaikan pencarian</p>
                <h2 id="needs-heading" class="mt-2 font-display text-2xl">Apa yang kamu butuhkan?</h2>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Pilih yang paling penting. Semua pilihan bersifat opsional.</p>
            </div>
            <fieldset>
                <legend class="text-sm font-semibold">Tujuan kunjungan</legend>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach (['work' => ['Kerja atau belajar', 'Butuh tempat nyaman untuk fokus'], 'relax' => ['Nongkrong santai', 'Untuk menikmati waktu luang'], 'family' => ['Bersama keluarga', 'Tempat yang nyaman untuk bersama'], 'outdoor' => ['Menikmati area outdoor', 'Cari suasana terbuka'], 'coffee' => ['Menikmati kopi', 'Fokus pada pilihan kopi'] ] as $value => [$label, $description])
                        <label class="flex cursor-pointer gap-3 rounded-xl border border-border bg-cream-50 p-4 transition has-[:checked]:border-terracotta-600 has-[:checked]:bg-terracotta-100">
                            <input type="radio" name="visit_purpose" value="{{ $value }}" @checked(old('visit_purpose') === $value) class="mt-1 h-4 w-4 accent-terracotta-600">
                            <span><span class="block font-semibold">{{ $label }}</span><span class="mt-1 block text-xs leading-5 text-text-secondary">{{ $description }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('visit_purpose')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </fieldset>
            <fieldset>
                <legend class="text-sm font-semibold">Batas budget menu</legend>
                <div class="mt-3 grid gap-3 sm:grid-cols-4">
                    @foreach (['any' => 'Bebas', 'under_15000' => 'Sampai Rp15 ribu', 'under_25000' => 'Sampai Rp25 ribu', 'under_40000' => 'Sampai Rp40 ribu'] as $value => $label)
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-border bg-cream-50 p-3 text-sm has-[:checked]:border-terracotta-600 has-[:checked]:bg-terracotta-100"><input type="radio" name="budget" value="{{ $value }}" @checked(old('budget', 'any') === $value) class="h-4 w-4 accent-terracotta-600"><span>{{ $label }}</span></label>
                    @endforeach
                </div>
                @error('budget')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </fieldset>
            <fieldset>
                <legend class="text-sm font-semibold">Fasilitas yang dibutuhkan</legend>
                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    @foreach ([['wifi', 'Wi-Fi'], ['power_outlet', 'Stopkontak'], ['parking', 'Parkir'], ['toilet', 'Toilet'], ['prayer_room', 'Tempat ibadah'], ['outdoor', 'Area outdoor']] as [$value, $label])
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-border bg-cream-50 p-3 text-sm has-[:checked]:border-leaf-700 has-[:checked]:bg-success-surface"><input type="checkbox" name="facility_codes[]" value="{{ $value }}" @checked(in_array($value, old('facility_codes', []), true)) class="h-4 w-4 accent-leaf-700"><span>{{ $label }}</span></label>
                    @endforeach
                </div>
                @error('facility_codes')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                @error('facility_codes.*')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </fieldset>
        </section>
        <button type="submit" class="min-h-12 rounded-xl bg-coffee-900 px-6 py-3 font-semibold text-cream-50 hover:bg-coffee-700">Hitung rekomendasi</button>
    </form>
</x-public-layout>

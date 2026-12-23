<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="identity-heading">
        <h2 id="identity-heading" class="font-display text-2xl sm:col-span-2">Identitas kedai</h2>
        <div class="sm:col-span-2">
            <label for="name" class="mb-2 block text-sm font-semibold">Nama kedai</label>
            <input id="name" name="name" value="{{ old('name', $coffeeShop?->name) }}" required maxlength="180" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
            @error('name')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="district_id" class="mb-2 block text-sm font-semibold">Kapanewon</label>
            <select id="district_id" name="district_id" required class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                <option value="">Pilih kapanewon</option>
                @foreach ($districts as $district)<option value="{{ $district->id }}" @selected(old('district_id', $coffeeShop?->district_id) == $district->id)>{{ $district->name }}</option>@endforeach
            </select>
            @error('district_id')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="address" class="mb-2 block text-sm font-semibold">Alamat</label>
            <input id="address" name="address" value="{{ old('address', $coffeeShop?->address) }}" maxlength="10000" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
        </div>
        <div><label for="latitude" class="mb-2 block text-sm font-semibold">Lintang</label><input id="latitude" name="latitude" value="{{ old('latitude', $coffeeShop?->latitude) }}" type="number" step="any" min="-90" max="90" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3"></div>
        <div><label for="longitude" class="mb-2 block text-sm font-semibold">Bujur</label><input id="longitude" name="longitude" value="{{ old('longitude', $coffeeShop?->longitude) }}" type="number" step="any" min="-180" max="180" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3"></div>
        <div><label for="phone" class="mb-2 block text-sm font-semibold">Telepon</label><input id="phone" name="phone" value="{{ old('phone', $coffeeShop?->phone) }}" maxlength="40" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3"></div>
        <div><label for="website_url" class="mb-2 block text-sm font-semibold">Situs web</label><input id="website_url" name="website_url" value="{{ old('website_url', $coffeeShop?->website_url) }}" type="url" maxlength="2048" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3"></div>
        <div class="sm:col-span-2"><label for="description" class="mb-2 block text-sm font-semibold">Deskripsi</label><textarea id="description" name="description" rows="4" class="w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">{{ old('description', $coffeeShop?->description) }}</textarea></div>
    </section>
    <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="status-heading">
        <h2 id="status-heading" class="font-display text-2xl sm:col-span-2">Status data</h2>
        <div><label for="status" class="mb-2 block text-sm font-semibold">Publikasi</label><select id="status" name="status" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">@foreach (['draft', 'active', 'archived'] as $status)<option value="{{ $status }}" @selected(old('status', $coffeeShop?->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></div>
        <div><label for="verification_status" class="mb-2 block text-sm font-semibold">Verifikasi</label><select id="verification_status" name="verification_status" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">@foreach (['pending', 'verified', 'rejected'] as $verification)<option value="{{ $verification }}" @selected(old('verification_status', $coffeeShop?->verification_status ?? 'pending') === $verification)>{{ ucfirst($verification) }}</option>@endforeach</select></div>
    </section>
    <div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.coffee-shops.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700">Batal</a><button type="submit" class="inline-flex min-h-11 items-center rounded-xl bg-coffee-900 px-5 py-2 text-sm font-semibold text-cream-50 hover:bg-coffee-700">Simpan kedai</button></div>
</form>

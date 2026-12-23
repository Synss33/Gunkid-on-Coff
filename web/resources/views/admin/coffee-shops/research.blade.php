<x-admin-layout title="Pemeriksaan data kedai">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <a href="{{ route('admin.coffee-shops.index') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">← Kembali ke data kedai</a>
            <p class="mt-5 text-sm font-semibold uppercase tracking-widest text-leaf-700">Pemeriksaan kedai</p>
            <h1 class="mt-2 font-display text-4xl sm:text-5xl">Periksa data kedai</h1>
            <p class="mt-4 max-w-2xl leading-7 text-text-secondary">{{ $coffeeShop->name }} · {{ $coffeeShop->district->name }}. Setiap penyimpanan menjadi histori baru sehingga perubahan data tetap dapat ditelusuri.</p>
        </div>
        <a href="{{ route('admin.coffee-shops.edit', $coffeeShop) }}" class="inline-flex min-h-11 items-center rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700 hover:bg-cream-200">Ubah identitas kedai</a>
    </div>

    @if (session('status'))
        <p role="status" class="mb-6 rounded-xl bg-success-surface p-4 text-sm text-success">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl bg-danger-surface p-4 text-sm text-danger">
            <p class="font-semibold">Periksa kembali data yang diisi.</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.coffee-shops.research.update', $coffeeShop) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="source-heading">
            <div class="sm:col-span-2">
                <h2 id="source-heading" class="font-display text-2xl">Sumber dan verifikasi</h2>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Catat tanggal pemeriksaan serta sumber informasi agar data dapat ditelusuri.</p>
            </div>
            <div>
                <label for="observed_on" class="mb-2 block text-sm font-semibold">Tanggal observasi</label>
                <input id="observed_on" name="observed_on" value="{{ old('observed_on', now()->toDateString()) }}" type="date" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('observed_on')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="verification_status" class="mb-2 block text-sm font-semibold">Status verifikasi</label>
                <select id="verification_status" name="verification_status" required class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                    @foreach (['pending', 'verified', 'rejected'] as $status)<option value="{{ $status }}" @selected(old('verification_status', 'pending') === $status)>{{ ucfirst($status) }}</option>@endforeach
                </select>
                @error('verification_status')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="source_reference" class="mb-2 block text-sm font-semibold">Bukti survei / sumber data</label>
                <input id="source_reference" name="source_reference" value="{{ old('source_reference') }}" maxlength="2048" placeholder="URL, kode foto, atau catatan lokasi survei" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('source_reference')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            @if ($referencePoint)
                <p class="sm:col-span-2 rounded-xl bg-cream-200 p-4 text-sm leading-6 text-text-secondary">Titik acuan aktif: <strong class="text-coffee-900">{{ $referencePoint->name }}</strong>. Informasi ini membantu menilai kemudahan akses.</p>
            @else
                <p class="sm:col-span-2 rounded-xl bg-warning-surface p-4 text-sm leading-6 text-warning">Belum ada titik acuan terverifikasi. Nilai aksesibilitas tetap dapat dicatat, tetapi periksa kembali dasar penilaiannya.</p>
            @endif
        </section>

        <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="c1-heading">
            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-widest text-leaf-700">C1 · Cost</p>
                <h2 id="c1-heading" class="mt-1 font-display text-2xl">Harga menu referensi</h2>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Masukkan satu menu kopi reguler. Nilai baru disimpan sebagai snapshot harga.</p>
            </div>
            <div>
                <label for="menu_name" class="mb-2 block text-sm font-semibold">Nama menu</label>
                <input id="menu_name" name="menu_name" value="{{ old('menu_name') }}" maxlength="150" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('menu_name')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="menu_price_rp" class="mb-2 block text-sm font-semibold">Harga (Rp)</label>
                <input id="menu_price_rp" name="menu_price_rp" value="{{ old('menu_price_rp') }}" type="number" min="1" max="4294967295" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('menu_price_rp')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="menu_source_reference" class="mb-2 block text-sm font-semibold">Bukti harga</label>
                <input id="menu_source_reference" name="menu_source_reference" value="{{ old('menu_source_reference') }}" maxlength="2048" placeholder="Foto menu atau URL" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('menu_source_reference')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="rounded-[20px] border border-border bg-cream-100 p-6 sm:p-8" aria-labelledby="c2-heading">
            <p class="text-xs font-semibold uppercase tracking-widest text-leaf-700">C2 · Benefit</p>
            <h2 id="c2-heading" class="mt-1 font-display text-2xl">Fasilitas tersedia</h2>
            <p class="mt-2 text-sm leading-6 text-text-secondary">Centang fasilitas yang terlihat saat survei. Status berlaku untuk seluruh snapshot fasilitas ini.</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <label class="flex min-h-12 items-center gap-3 rounded-xl border border-border bg-cream-50 px-4 py-3 text-sm font-semibold">
                        <input type="checkbox" name="facility_ids[]" value="{{ $facility->id }}" @checked(in_array($facility->id, old('facility_ids', $coffeeShop->facilities->where('pivot.available', true)->pluck('id')->all()), true))" class="size-5 rounded border-coffee-500 text-coffee-900">
                        {{ $facility->name }}
                    </label>
                @endforeach
            </div>
            @error('facility_ids')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
        </section>

        <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="observation-heading">
            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-widest text-leaf-700">C3–C4 · Benefit</p>
                <h2 id="observation-heading" class="mt-1 font-display text-2xl">Observasi rubrik</h2>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Skala 1–5. Setiap perubahan membuat versi observasi baru dan menyimpan bukti catatan.</p>
            </div>
            <div>
                <label for="c3_score" class="mb-2 block text-sm font-semibold">C3 · Suasana</label>
                <input id="c3_score" name="c3_score" value="{{ old('c3_score') }}" type="number" min="1" max="5" step="0.01" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('c3_score')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="c4_score" class="mb-2 block text-sm font-semibold">C4 · Aksesibilitas</label>
                <input id="c4_score" name="c4_score" value="{{ old('c4_score') }}" type="number" min="1" max="5" step="0.01" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('c4_score')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="observation_notes" class="mb-2 block text-sm font-semibold">Catatan dan bukti observasi</label>
                <textarea id="observation_notes" name="observation_notes" rows="4" maxlength="10000" placeholder="Jelaskan dasar pemberian skor..." class="w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">{{ old('observation_notes') }}</textarea>
                @error('observation_notes')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="grid gap-5 rounded-[20px] border border-border bg-cream-100 p-6 sm:grid-cols-2 sm:p-8" aria-labelledby="c5-heading">
            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-widest text-leaf-700">C5 · Benefit</p>
                <h2 id="c5-heading" class="mt-1 font-display text-2xl">Rating publik</h2>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Snapshot rating tetap disimpan agar perubahan sumber dapat ditelusuri.</p>
            </div>
            <div>
                <label for="rating" class="mb-2 block text-sm font-semibold">Rating (1–5)</label>
                <input id="rating" name="rating" value="{{ old('rating') }}" type="number" min="1" max="5" step="0.01" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('rating')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="rating_count" class="mb-2 block text-sm font-semibold">Jumlah ulasan</label>
                <input id="rating_count" name="rating_count" value="{{ old('rating_count') }}" type="number" min="0" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('rating_count')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="rating_source_url" class="mb-2 block text-sm font-semibold">URL sumber rating</label>
                <input id="rating_source_url" name="rating_source_url" value="{{ old('rating_source_url') }}" type="url" maxlength="2048" placeholder="https://..." class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                @error('rating_source_url')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3"><a href="{{ route('admin.coffee-shops.index') }}" class="inline-flex min-h-11 items-center rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700">Batal</a><button type="submit" class="inline-flex min-h-11 items-center rounded-xl bg-coffee-900 px-5 py-2 text-sm font-semibold text-cream-50 hover:bg-coffee-700">Simpan pemeriksaan</button></div>
    </form>

    <section class="mt-12 space-y-5" aria-labelledby="history-heading">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-leaf-700">Audit data</p>
            <h2 id="history-heading" class="mt-2 font-display text-3xl">Histori observasi dan rating</h2>
        </div>
        <div class="grid gap-5 lg:grid-cols-2">
            <div class="rounded-[20px] border border-border bg-cream-100 p-6">
                <h3 class="font-display text-xl">Observasi</h3>
                <div class="mt-4 space-y-3">
                    @forelse ($coffeeShop->observations as $observation)
                        <article class="rounded-xl border border-border bg-cream-50 p-4 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2"><strong>Versi {{ $observation->version }}</strong><span class="rounded-full {{ $observation->observation_status === 'verified' ? 'bg-success-surface text-success' : 'bg-warning-surface text-warning' }} px-3 py-1 text-xs font-semibold">{{ ucfirst($observation->observation_status) }}</span></div>
                            <p class="mt-2 text-text-secondary">{{ $observation->observed_on?->format('d/m/Y') ?: 'Tanggal tidak tersedia' }} · {{ $observation->source_type === 'direct_survey' ? 'Survei langsung' : $observation->source_type }}</p>
                            @if ($observation->alternativeScores->isNotEmpty())<p class="mt-2 font-semibold">@foreach ($observation->alternativeScores as $score){{ $score->criterion->code }} {{ number_format((float) $score->value, 2, ',', '.') }}@if (! $loop->last) · @endif @endforeach</p>@endif
                            @if ($observation->notes)<p class="mt-2 leading-6 text-text-secondary">{{ $observation->notes }}</p>@endif
                        </article>
                    @empty
                        <p class="rounded-xl bg-cream-200 p-4 text-sm text-text-secondary">Belum ada observasi tersimpan.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-[20px] border border-border bg-cream-100 p-6">
                <h3 class="font-display text-xl">Rating publik</h3>
                <div class="mt-4 space-y-3">
                    @forelse ($coffeeShop->ratingSnapshots as $snapshot)
                        <article class="rounded-xl border border-border bg-cream-50 p-4 text-sm"><div class="flex flex-wrap items-center justify-between gap-2"><strong>{{ $snapshot->provider === 'survey' ? 'Pemeriksaan lapangan' : 'Sumber data' }} · {{ number_format((float) $snapshot->rating, 2, ',', '.') }}/5</strong><span class="rounded-full {{ $snapshot->is_current ? 'bg-success-surface text-success' : 'bg-cream-200 text-text-secondary' }} px-3 py-1 text-xs font-semibold">{{ $snapshot->is_current ? 'Saat ini' : 'Arsip' }}</span></div><p class="mt-2 text-text-secondary">{{ $snapshot->captured_at?->format('d/m/Y H:i') }} · {{ $snapshot->rating_count !== null ? $snapshot->rating_count.' ulasan' : 'jumlah ulasan tidak tersedia' }}</p></article>
                    @empty
                        <p class="rounded-xl bg-cream-200 p-4 text-sm text-text-secondary">Belum ada snapshot rating.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-admin-layout>

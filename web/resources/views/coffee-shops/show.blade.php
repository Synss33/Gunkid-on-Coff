<x-public-layout title="{{ $coffeeShop->name }}">
    <a href="{{ route('coffee-shops.index') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">← Kembali ke Jelajah</a>

    @php $photo = $coffeeShop->photos->first(); $photoUrl = $photo ? asset('storage/'.$photo->path) : asset('images/coffee-shop-fallback.svg'); $photoAlt = $photo?->alt_text ?: 'Suasana '.$coffeeShop->name; @endphp

    <section class="relative mt-8 isolate overflow-hidden rounded-[24px] border border-border bg-coffee-950" aria-label="Foto {{ $coffeeShop->name }}">
        <img src="{{ $photoUrl }}" alt="" aria-hidden="true" class="absolute inset-0 -z-20 h-full w-full scale-110 object-cover opacity-45 blur-xl" onerror="this.onerror=null;this.src='{{ asset('images/coffee-shop-fallback.svg') }}';">
        <div class="absolute inset-0 -z-10 bg-coffee-950/55"></div>
        <div class="relative grid min-h-[18rem] place-items-center p-4 sm:min-h-[24rem] sm:p-8">
            <img src="{{ $photoUrl }}" alt="{{ $photoAlt }}" class="max-h-[32rem] w-full object-contain" loading="eager" onerror="this.onerror=null;this.src='{{ asset('images/coffee-shop-fallback.svg') }}';">
        </div>
        @if ($photo?->credit)
            <p class="absolute bottom-3 right-4 rounded-full bg-coffee-950/70 px-3 py-1 text-xs text-cream-50">Foto: {{ $photo->credit }}</p>
        @endif
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-leaf-700">{{ $coffeeShop->district->name }}</p>
            <h1 class="mt-3 font-display text-5xl">{{ $coffeeShop->name }}</h1>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="rounded-full bg-success-surface px-3 py-1 text-xs font-semibold text-success">Terverifikasi</span>
            </div>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-text-secondary">{{ $coffeeShop->description ?: 'Deskripsi kedai belum dilengkapi.' }}</p>
            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-text-secondary">Alamat</dt>
                    <dd class="mt-1 font-semibold">{{ $coffeeShop->address ?: 'Belum tersedia' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-text-secondary">Jam buka</dt>
                    <dd class="mt-1 font-semibold">{{ $coffeeShop->opening_hours ?: 'Belum tersedia' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-text-secondary">Telepon</dt>
                    <dd class="mt-1 font-semibold">{{ $coffeeShop->phone ?: 'Belum tersedia' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-text-secondary">Rating publik</dt>
                    <dd class="mt-1 font-semibold">
                        @if ($coffeeShop->ratingSnapshots->first())
                            {{ number_format((float) $coffeeShop->ratingSnapshots->first()->rating, 1, ',', '.') }}/5
                            @if ($coffeeShop->ratingSnapshots->first()->rating_count !== null)<span class="font-normal text-text-secondary">({{ number_format($coffeeShop->ratingSnapshots->first()->rating_count, 0, ',', '.') }} ulasan)</span>@endif
                        @else
                            Belum tersedia
                        @endif
                    </dd>
                </div>
            </dl>
            @if ($coffeeShop->ratingSnapshots->first())
                <p class="mt-5 text-sm text-text-secondary">
                    Sumber rating: data publik
                    @if ($coffeeShop->ratingSnapshots->first()->source_url)
                        · <a href="{{ $coffeeShop->ratingSnapshots->first()->source_url }}" target="_blank" rel="noreferrer" class="font-semibold text-coffee-700 underline">Buka sumber</a>
                    @endif
                </p>
            @endif
        </div>
        @if ($coffeeShop->latitude !== null && $coffeeShop->longitude !== null)
            <div id="shop-map" class="min-h-72 rounded-[20px] border border-border bg-cream-200" data-shop-detail-map data-latitude="{{ $coffeeShop->latitude }}" data-longitude="{{ $coffeeShop->longitude }}" data-name="{{ $coffeeShop->name }}" aria-label="Peta lokasi {{ $coffeeShop->name }}"></div>
        @else
            <div class="grid min-h-72 place-items-center rounded-[20px] border border-border bg-cream-100 p-6 text-center text-sm leading-6 text-text-secondary">Peta belum tersedia karena koordinat lokasi belum tercatat.</div>
        @endif
    </div>

    <div class="mt-12 grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <section aria-labelledby="menu-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-terracotta-600">Pilihan kedai</p>
                    <h2 id="menu-heading" class="mt-2 font-display text-3xl">Menu rekomendasi</h2>
                </div>
                <span class="rounded-full bg-terracotta-100 px-3 py-1 text-xs font-semibold text-coffee-700">Untuk dicoba</span>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @forelse ($coffeeShop->menuItems as $item)
                    @php
                        $categoryLabels = ['coffee' => 'Kopi', 'non_coffee' => 'Non-kopi', 'food' => 'Makanan', 'snack' => 'Camilan'];
                        $category = $item->category ?: 'menu';
                    @endphp
                    <article class="group relative flex h-full flex-col overflow-hidden rounded-[20px] border border-border bg-cream-100 p-5 transition hover:-translate-y-0.5 hover:border-coffee-500 hover:shadow-[0_8px_24px_rgb(43_29_22_/_0.08)]">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-coffee-900 text-cream-50" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                                    @if ($category === 'coffee')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h11v6.25A3.75 3.75 0 0 1 12.25 18h-3.5A3.75 3.75 0 0 1 5 14.25V8Zm11 2h1.5a2.5 2.5 0 0 1 0 5H16M8 5.5c0-1 1-1.5 1-2.5M12 5.5c0-1 1-1.5 1-2.5"/>
                                    @elseif ($category === 'non_coffee')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10l-1 10H8L7 8Zm2-3h6M12 5v3m3-5 2-1M9 5 7 3m3 5v5m4-5v5"/>
                                    @elseif ($category === 'food')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16a8 8 0 0 1-16 0Zm2.5 0a5.5 5.5 0 0 0 11 0M7 5v4m2-4v4m-1-4v4m8-4v8"/>
                                    @elseif ($category === 'snack')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm-3 5h.01M15 9h.01M9 14h.01M14 15h.01"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 6h14M5 12h14M5 18h14"/>
                                    @endif
                                </svg>
                            </span>
                            <span class="rounded-full bg-success-surface px-2.5 py-1 text-[0.7rem] font-semibold text-success">Terverifikasi</span>
                        </div>
                        <div class="mt-5 flex-1">
                            <p class="text-xs font-semibold uppercase tracking-wider text-leaf-700">{{ $categoryLabels[$item->category] ?? ucfirst($item->category ?: 'Menu') }}</p>
                            <h3 class="mt-1 min-h-[3.5rem] text-lg font-semibold leading-7 text-coffee-950">{{ $item->name }}</h3>
                        </div>
                        <div class="mt-5 flex items-end justify-between gap-3 border-t border-border pt-4">
                            @if ($item->is_price_reference)
                                <span class="text-xs text-text-secondary">Harga dapat berubah</span>
                                <strong class="text-sm text-coffee-700">Rp{{ number_format($item->price_rp, 0, ',', '.') }}</strong>
                            @else
                                <span class="text-xs text-text-secondary">Harga dapat berubah</span>
                                <strong class="text-sm text-coffee-700">Cek di kedai</strong>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-[20px] border border-dashed border-border bg-cream-100 p-6 sm:col-span-2">
                        <p class="font-semibold text-coffee-950">Menu belum tersedia.</p>
                        <p class="mt-1 text-sm leading-6 text-text-secondary">Belum ada menu yang tercatat dan terverifikasi untuk kedai ini.</p>
                    </div>
                @endforelse
            </div>
        </section>
        <section aria-labelledby="facility-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-leaf-700">Pendukung kunjungan</p>
                    <h2 id="facility-heading" class="mt-2 font-display text-3xl">Fasilitas</h2>
                </div>
                <span class="rounded-full bg-success-surface px-3 py-1 text-xs font-semibold text-success">Tersedia</span>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @forelse ($coffeeShop->facilities as $facility)
                    @php
                        $facilityIcons = ['parking' => 'P', 'toilet' => 'T', 'prayer_room' => 'I', 'wifi' => 'W', 'power_outlet' => 'S', 'indoor' => 'D', 'outdoor' => 'L'];
                    @endphp
                    <article class="flex items-center gap-3 rounded-[20px] border border-border bg-cream-100 p-4 transition hover:border-leaf-500 hover:bg-success-surface/40">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-leaf-700 text-sm font-bold text-cream-50" aria-hidden="true">{{ $facilityIcons[$facility->code] ?? '✓' }}</span>
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-coffee-950">{{ $facility->name }}</h3>
                            <p class="mt-1 text-xs font-medium text-success">Tersedia · terverifikasi</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[20px] border border-dashed border-border bg-cream-100 p-6 sm:col-span-2">
                        <p class="font-semibold text-coffee-950">Fasilitas belum tersedia.</p>
                        <p class="mt-1 text-sm leading-6 text-text-secondary">Belum ada fasilitas yang tercatat dan terverifikasi untuk kedai ini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    @php
        $approvedReviews = $coffeeShop->reviews;
        $reviewCount = $approvedReviews->count();
        $averageRating = $reviewCount > 0 ? round((float) $approvedReviews->avg('rating'), 1) : null;
    @endphp

    <section id="ulasan" class="mt-14 scroll-mt-8" aria-labelledby="reviews-heading">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-terracotta-600">Pengalaman pengunjung</p>
                <h2 id="reviews-heading" class="mt-2 font-display text-3xl">Kritik, saran, dan bintang</h2>
                <p class="mt-3 max-w-2xl leading-7 text-text-secondary">Bagikan pengalamanmu tentang kedai ini. Setiap ulasan akan tampil setelah diperiksa admin.</p>
            </div>
            <div class="min-w-56 rounded-[20px] border border-border bg-cream-100 px-5 py-4">
                @if ($reviewCount > 0)
                    <p class="text-sm text-text-secondary">Rata-rata bintang pengunjung</p>
                    <p class="mt-1 flex items-center gap-2 font-display text-3xl">
                        <span class="text-terracotta-600" aria-hidden="true">★</span>
                        <span>{{ number_format($averageRating, 1, ',', '.') }}/5</span>
                    </p>
                    <p class="mt-1 text-xs text-text-secondary">{{ $reviewCount }} ulasan ditampilkan</p>
                @else
                    <p class="text-sm font-semibold text-coffee-950">Belum ada ulasan</p>
                    <p class="mt-1 text-xs text-text-secondary">Jadilah pengunjung pertama yang memberi bintang.</p>
                @endif
            </div>
        </div>

        @if (session('review_status'))
            <p role="status" class="mt-6 rounded-xl bg-success-surface p-4 text-sm text-success">{{ session('review_status') }}</p>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-[24px] border border-border bg-cream-100 p-6 sm:p-8">
                <h3 class="font-display text-2xl">Tulis ulasan</h3>
                <p class="mt-2 text-sm leading-6 text-text-secondary">Email hanya dipakai admin untuk memeriksa ulasan dan tidak ditampilkan ke publik.</p>

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-xl bg-danger-surface p-4 text-sm text-danger">
                        <p class="font-semibold">Periksa kembali isian Anda.</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('coffee-shops.reviews.store', $coffeeShop) }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="review-name" class="mb-2 block text-sm font-semibold">Nama</label>
                        <input id="review-name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">
                        @error('name')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="review-email" class="mb-2 block text-sm font-semibold">Email</label>
                        <input id="review-email" name="email" value="{{ old('email') }}" type="email" required maxlength="255" autocomplete="email" class="min-h-12 w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3" aria-describedby="review-email-hint">
                        <p id="review-email-hint" class="mt-2 text-xs text-text-secondary">Tidak ditampilkan di halaman publik.</p>
                        @error('email')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <fieldset>
                        <legend class="mb-2 block text-sm font-semibold">Bintang</legend>
                        <div class="flex flex-wrap gap-2">
                            @for ($star = 5; $star >= 1; $star--)
                                <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-xl border border-coffee-500 bg-cream-50 px-3 py-2 text-sm font-semibold has-[:checked]:border-terracotta-600 has-[:checked]:bg-terracotta-100">
                                    <input type="radio" name="rating" value="{{ $star }}" class="size-4 accent-terracotta-600" @checked((int) old('rating') === $star) required>
                                    <span aria-hidden="true" class="text-terracotta-600">★</span>
                                    <span>{{ $star }}<span class="sr-only"> bintang</span></span>
                                </label>
                            @endfor
                        </div>
                        @error('rating')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                    </fieldset>
                    <div>
                        <label for="review-comment" class="mb-2 block text-sm font-semibold">Komentar / kritik</label>
                        <textarea id="review-comment" name="comment" rows="4" required maxlength="2000" placeholder="Ceritakan pengalamanmu tentang rasa, suasana, atau pelayanan." class="w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">{{ old('comment') }}</textarea>
                        @error('comment')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="review-suggestion" class="mb-2 block text-sm font-semibold">Saran <span class="font-normal text-text-secondary">(opsional)</span></label>
                        <textarea id="review-suggestion" name="suggestion" rows="3" maxlength="2000" placeholder="Saran untuk kedai ini." class="w-full rounded-xl border border-coffee-500 bg-cream-50 px-4 py-3">{{ old('suggestion') }}</textarea>
                        @error('suggestion')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-coffee-900 px-5 py-3 font-semibold text-cream-50 hover:bg-coffee-700">Kirim ulasan</button>
                </form>
            </div>

            <div class="rounded-[24px] border border-border bg-cream-100 p-6 sm:p-8">
                <h3 class="font-display text-2xl">Ulasan pengunjung</h3>
                <div class="mt-5 space-y-4">
                    @forelse ($approvedReviews as $review)
                        <article class="rounded-[20px] border border-border bg-cream-50 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-coffee-950">{{ $review->name }}</p>
                                    <p class="mt-1 text-xs text-text-secondary">{{ $review->created_at?->format('d/m/Y') }}</p>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="inline-flex items-center gap-0.5 text-lg" aria-hidden="true">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <span class="{{ $star <= $review->rating ? 'text-terracotta-600' : 'text-cream-200' }}">★</span>
                                        @endfor
                                    </span>
                                    <span class="sr-only">{{ $review->rating }} dari 5 bintang</span>
                                    <span class="ml-1 text-xs font-semibold text-text-secondary">{{ $review->rating }}/5</span>
                                </div>
                            </div>
                            <p class="mt-3 whitespace-pre-line leading-7 text-text-secondary">{{ $review->comment }}</p>
                            @if (filled($review->suggestion))
                                <div class="mt-4 rounded-xl bg-cream-100 p-4">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-leaf-700">Saran</p>
                                    <p class="mt-1 whitespace-pre-line text-sm leading-6 text-text-secondary">{{ $review->suggestion }}</p>
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="rounded-[20px] border border-dashed border-border bg-cream-50 p-6 text-sm leading-6 text-text-secondary">Belum ada ulasan yang ditampilkan. Ulasan baru akan muncul di sini setelah diperiksa admin.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-public-layout>

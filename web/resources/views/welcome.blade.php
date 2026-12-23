<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Temukan coffee shop yang sesuai kebutuhanmu di Kabupaten Gunungkidul.">
        <title>{{ config('app.name', 'Gunkid on Coff') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream-50 text-coffee-950 antialiased">
        <main class="relative isolate flex min-h-screen overflow-hidden">
            <img src="{{ asset('images/gunungkidul-hero.jpg') }}" alt="Pemandangan perbukitan hijau dan batu karst" class="absolute inset-0 -z-30 h-full w-full object-cover object-center" onerror="this.onerror=null;this.src='{{ asset('images/coffee-shop-fallback.svg') }}';">
            <div class="absolute inset-0 -z-20 bg-cream-50/35"></div>
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(110deg,rgb(255_253_248_/_0.94)_0%,rgb(248_241_231_/_0.78)_42%,rgb(49_92_69_/_0.38)_100%)]"></div>

            <div class="mx-auto flex w-full max-w-[1200px] flex-1 flex-col px-5 py-6 sm:px-8 sm:py-8">
                <header class="flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="inline-flex min-h-11 flex-col justify-center" aria-label="Gunkid on Coff, beranda">
                        <span class="font-display text-2xl font-semibold tracking-tight text-coffee-950 sm:text-3xl">Gunkid on Coff<span class="text-terracotta-600">.</span></span>
                        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.24em] text-leaf-700">Kabupaten Gunungkidul</span>
                    </a>
                    <a href="{{ route('coffee-shops.index') }}" class="hidden min-h-11 items-center rounded-full border border-coffee-700/40 bg-cream-50/75 px-4 text-sm font-semibold text-coffee-700 shadow-sm backdrop-blur-sm transition hover:border-coffee-700 hover:bg-cream-50 sm:inline-flex">Jelajah kedai</a>
                </header>

                <section class="flex flex-1 items-center py-16 sm:py-20 lg:py-24" aria-labelledby="hero-title">
                    <div class="grid w-full gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(20rem,0.72fr)] lg:items-center lg:gap-20">
                        <div class="max-w-3xl">
                            <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-terracotta-600/25 bg-terracotta-100/90 px-3 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-coffee-700 shadow-sm backdrop-blur-sm">
                                <span class="h-2 w-2 rounded-full bg-terracotta-600" aria-hidden="true"></span>
                                Kopi, ruang, dan perjalanan
                            </p>
                            <h1 id="hero-title" class="max-w-2xl font-display text-5xl leading-[0.98] tracking-tight text-coffee-950 sm:text-7xl lg:text-[5.5rem]">Temukan tempat ngopi yang pas.</h1>
                            <p class="mt-6 max-w-xl text-base leading-7 text-text-secondary sm:text-lg sm:leading-8">Jelajahi coffee shop di Gunungkidul berdasarkan lokasi, radius, dan kebutuhanmu.</p>
                            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                                <a href="{{ route('recommendations.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-terracotta-600 px-5 py-3 font-semibold text-cream-50 shadow-[0_8px_24px_rgb(43_29_22_/_0.16)] transition hover:bg-coffee-700">Cari rekomendasi <span class="ml-2" aria-hidden="true">→</span></a>
                                <a href="{{ route('coffee-shops.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-coffee-700/50 bg-cream-50/80 px-5 py-3 font-semibold text-coffee-700 shadow-sm backdrop-blur-sm transition hover:border-coffee-700 hover:bg-cream-50">Lihat semua kedai</a>
                            </div>
                        </div>

                        <aside class="max-w-md rounded-[28px] border border-border bg-cream-50/95 p-6 text-coffee-950 shadow-[0_16px_40px_rgb(43_29_22_/_0.12)] backdrop-blur-md sm:p-8" aria-labelledby="process-title">
                            <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-terracotta-600">Mulai dari sini</p>
                                    <h2 id="process-title" class="mt-2 font-display text-3xl text-coffee-950">Pilihan yang lebih personal.</h2>
                                </div>
                                <span class="whitespace-nowrap rounded-full bg-success-surface px-3 py-1 text-xs font-semibold text-success">5 kriteria</span>
                            </div>
                            <ol class="mt-7 space-y-5">
                                <li class="flex gap-4 border-b border-border pb-5"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-terracotta-600 text-sm font-bold text-cream-50">1</span><div><h3 class="font-semibold text-coffee-950">Tentukan lokasi</h3><p class="mt-1 text-sm leading-6 text-text-secondary">Gunakan titik dan radius pencarianmu.</p></div></li>
                                <li class="flex gap-4 border-b border-border pb-5"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-leaf-700 text-sm font-bold text-cream-50">2</span><div><h3 class="font-semibold text-coffee-950">Susun prioritas</h3><p class="mt-1 text-sm leading-6 text-text-secondary">Pilih apa yang paling penting untukmu.</p></div></li>
                                <li class="flex gap-4"><span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-coffee-950 text-sm font-bold text-cream-50">3</span><div><h3 class="font-semibold text-coffee-950">Kenali pilihanmu</h3><p class="mt-1 text-sm leading-6 text-text-secondary">Dapatkan hasil dengan alasan yang jelas.</p></div></li>
                            </ol>
                        </aside>
                    </div>
                </section>

                <footer class="flex flex-col gap-2 border-t border-coffee-700/20 pt-4 text-xs text-text-secondary">
                    <span>Ruang kopi dengan nuansa alam Gunungkidul.</span>
                </footer>
            </div>
        </main>
    </body>
</html>

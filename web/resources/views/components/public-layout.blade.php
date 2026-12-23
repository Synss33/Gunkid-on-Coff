@props(['title'])
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} · {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream-50 text-coffee-950 antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-5 focus:top-4 focus:z-10 focus:rounded-lg focus:bg-cream-50 focus:p-4">Lewati ke konten</a>
        <header class="border-b border-border bg-cream-100">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-4 px-5 py-5 sm:px-8">
                <a href="{{ route('home') }}" class="flex min-h-11 flex-col justify-center">
                    <span class="font-display text-2xl font-semibold">Gunkid on Coff<span class="text-terracotta-600">.</span></span>
                    <span class="text-xs font-semibold uppercase tracking-widest text-leaf-700">Kabupaten Gunungkidul</span>
                </a>
                <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-4 text-sm font-semibold">
                    <a href="{{ route('coffee-shops.index') }}" class="text-coffee-700 underline underline-offset-4">Jelajah</a>
                    <a href="{{ route('recommendations.create') }}" class="text-coffee-700 underline underline-offset-4">Cari rekomendasi</a>
                    <a href="{{ route('method') }}" class="text-coffee-700 underline underline-offset-4">Cara menggunakan</a>
                    <a href="{{ route('admin.login') }}" class="text-coffee-700 underline underline-offset-4">Admin</a>
                </nav>
            </div>
        </header>
        <main id="main" class="mx-auto max-w-[1200px] px-5 py-10 sm:px-8 sm:py-14">{{ $slot }}</main>
        <footer class="mx-auto max-w-[1200px] px-5 pb-8 text-sm text-text-secondary sm:px-8">Gunkid on Coff · Kabupaten Gunungkidul</footer>
    </body>
</html>

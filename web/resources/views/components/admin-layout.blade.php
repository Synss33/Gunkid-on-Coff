@props(['title'])
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $title }} · {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream-50 text-coffee-950 antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-5 focus:top-4 focus:z-10 focus:rounded-lg focus:bg-cream-50 focus:p-4">Lewati ke konten</a>
        <header class="border-b border-border bg-cream-100">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-4 px-5 py-5 sm:px-8">
                <a href="{{ route('home') }}" class="flex min-h-11 flex-col justify-center">
                    <span class="font-display text-2xl font-semibold">Gunkid on Coff<span class="text-terracotta-600">.</span></span>
                    <span class="text-xs font-semibold uppercase tracking-widest text-leaf-700">Ruang pengelola</span>
                </a>
                @auth
                    <nav aria-label="Navigasi admin" class="flex flex-wrap items-center gap-3 sm:gap-5">
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">Dashboard</a>
                        <a href="{{ route('admin.coffee-shops.index') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">Kedai</a>
                        <a href="{{ route('admin.reviews.index') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">Ulasan</a>
                        <span class="max-w-48 break-words text-sm text-text-secondary">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="min-h-11 rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700 hover:bg-cream-200">Keluar</button>
                        </form>
                    </nav>
                @else
                    <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-coffee-700 underline underline-offset-4">Kembali ke beranda</a>
                @endauth
            </div>
        </header>
        <main id="main" class="mx-auto max-w-[1200px] px-5 py-10 sm:px-8 sm:py-14">
            {{ $slot }}
        </main>
        <footer class="mx-auto max-w-[1200px] px-5 pb-8 text-sm text-text-secondary sm:px-8">Gunkid on Coff · Kabupaten Gunungkidul</footer>
    </body>
</html>

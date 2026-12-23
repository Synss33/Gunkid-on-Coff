<x-admin-layout title="Dashboard admin">
    <div class="mb-9 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-leaf-700">Ringkasan pengelolaan</p>
            <h1 class="font-display text-4xl sm:text-5xl">Dashboard</h1>
            <p class="mt-4 max-w-2xl leading-7 text-text-secondary">Pantau publikasi kedai dan status pemeriksaan datanya.</p>
        </div>
        <span class="rounded-full bg-success-surface px-4 py-2 text-sm font-semibold text-success">Admin aktif</span>
    </div>
    <div class="mb-8 flex flex-wrap gap-3">
        <a href="{{ route('admin.coffee-shops.index') }}" class="inline-flex min-h-11 items-center rounded-xl bg-coffee-900 px-5 py-2 text-sm font-semibold text-cream-50 hover:bg-coffee-700">Kelola kedai</a>
         <a href="{{ route('admin.coffee-shops.create') }}" class="inline-flex min-h-11 items-center rounded-xl border border-coffee-700 px-5 py-2 text-sm font-semibold text-coffee-700 hover:bg-cream-200">Tambah kedai lokal</a>
    </div>
    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (['Total kedai' => $totalShops, 'Kedai aktif' => $activeShops, 'Perlu diperiksa' => $pendingShops, 'Kedai terverifikasi' => $verifiedShops] as $label => $count)
            <div class="rounded-[20px] border border-border bg-cream-100 p-6">
                <dt class="text-sm font-semibold text-text-secondary">{{ $label }}</dt>
                <dd class="mt-4 text-4xl font-bold tabular-nums">{{ number_format($count, 0, ',', '.') }}</dd>
            </div>
        @endforeach
    </dl>
    @if ($totalShops === 0)
        <section class="mt-8 rounded-[20px] border border-border p-6 sm:p-8" aria-labelledby="empty-heading">
            <h2 id="empty-heading" class="font-display text-2xl">Belum ada kedai yang terdaftar.</h2>
            <p class="mt-3 max-w-2xl leading-7 text-text-secondary">Ringkasan akan terisi setelah data kedai ditambahkan. Data yang belum diperiksa tidak digunakan sebagai rekomendasi terverifikasi.</p>
        </section>
    @endif
    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-[20px] border border-border p-6 sm:p-8" aria-labelledby="source-heading">
            <h2 id="source-heading" class="font-display text-2xl">Sumber data</h2>
            <p class="mt-4 leading-7 text-text-secondary">Data kedai dimasukkan melalui pengelolaan admin dan pemeriksaan lapangan.</p>
            <a href="{{ route('admin.coffee-shops.index') }}" class="mt-4 inline-flex font-semibold text-coffee-700 underline underline-offset-4">Buka data kedai</a>
        </section>
        <section class="rounded-[20px] border border-border p-6 sm:p-8" aria-labelledby="reference-heading">
            <h2 id="reference-heading" class="font-display text-2xl">Titik acuan survei</h2>
            @if ($referencePoint)
                <p class="mt-4 font-semibold">{{ $referencePoint->name }}</p>
                <p class="mt-2 text-sm text-success">Terverifikasi dan aktif untuk penilaian aksesibilitas.</p>
            @else
                <p class="mt-4 leading-7 text-text-secondary">Belum ada titik acuan terverifikasi yang aktif. Tetapkan titik acuan sebelum memulai survei aksesibilitas.</p>
            @endif
        </section>
    </div>
    <p class="mt-6 max-w-3xl text-sm leading-6 text-text-secondary">Status kedai terverifikasi menunjukkan pemeriksaan identitas lokasi. Kelayakan rekomendasi juga memerlukan nilai kelima kriteria yang lengkap dan terverifikasi.</p>
</x-admin-layout>

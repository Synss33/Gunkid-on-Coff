<x-admin-layout title="Tunggu sebelum mencoba lagi">
    <section class="mx-auto max-w-xl rounded-[20px] border border-border bg-cream-100 p-6 sm:p-8">
        <p class="mb-4 text-sm font-semibold uppercase tracking-widest text-warning">Percobaan masuk dibatasi</p>
        <h1 class="font-display text-3xl">Tunggu sebentar.</h1>
        <p class="mt-4 leading-7 text-text-secondary">Terlalu banyak percobaan masuk. Tunggu satu menit sebelum mencoba kembali.</p>
        <a href="{{ route('admin.login') }}" class="mt-6 inline-flex min-h-11 items-center rounded-xl bg-coffee-900 px-5 py-3 font-semibold text-cream-50 hover:bg-coffee-700">Kembali ke halaman masuk</a>
    </section>
</x-admin-layout>

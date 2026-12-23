<x-admin-layout title="Ubah kedai">
    <div class="mb-8">
        <a href="{{ route('admin.coffee-shops.index') }}" class="text-sm font-semibold text-coffee-700 underline underline-offset-4">← Kembali ke data kedai</a>
        <h1 class="mt-5 font-display text-4xl">Ubah kedai</h1>
        <p class="mt-3 max-w-2xl leading-7 text-text-secondary">Perubahan penting dicatat pada audit log.</p>
    </div>
    @include('admin.coffee-shops.form', ['action' => route('admin.coffee-shops.update', $coffeeShop), 'method' => 'PUT', 'coffeeShop' => $coffeeShop])
</x-admin-layout>

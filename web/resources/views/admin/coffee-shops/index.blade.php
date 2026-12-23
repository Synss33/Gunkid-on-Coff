<x-admin-layout title="Data kedai">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-leaf-700">Dataset kedai</p>
            <h1 class="font-display text-4xl sm:text-5xl">Kelola kedai</h1>
            <p class="mt-4 max-w-2xl leading-7 text-text-secondary">Kelola informasi kedai, pemeriksaan data, dan publikasi. Hanya kedai aktif dengan data terverifikasi yang masuk rekomendasi.</p>
        </div>
        <div class="flex flex-wrap gap-3">
             <a href="{{ route('admin.coffee-shops.create') }}" class="inline-flex min-h-11 items-center rounded-xl bg-coffee-900 px-5 py-2 text-sm font-semibold text-cream-50 hover:bg-coffee-700">Tambah kedai</a>
        </div>
    </div>

    @if (session('status'))
        <p role="status" class="mb-6 rounded-xl bg-success-surface p-4 text-sm text-success">{{ session('status') }}</p>
    @endif

    <div class="overflow-x-auto rounded-[20px] border border-border bg-cream-100">
        <table class="min-w-full text-left text-sm">
            <caption class="sr-only">Daftar kedai</caption>
            <thead class="border-b border-border text-text-secondary">
                <tr>
                    <th scope="col" class="px-5 py-4 font-semibold">Nama</th>
                    <th scope="col" class="px-5 py-4 font-semibold">Wilayah</th>
                    <th scope="col" class="px-5 py-4 font-semibold">Status</th>
                    <th scope="col" class="px-5 py-4 font-semibold">Verifikasi</th>
                    <th scope="col" class="px-5 py-4 font-semibold"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($coffeeShops as $coffeeShop)
                    <tr>
                        <td class="px-5 py-4 align-top">
                            <p class="font-semibold">{{ $coffeeShop->name }}</p>
                            <p class="mt-1 text-xs text-text-secondary">Informasi kedai</p>
                        </td>
                        <td class="px-5 py-4 align-top text-text-secondary">{{ $coffeeShop->district->name }}</td>
                        <td class="px-5 py-4 align-top"><span class="rounded-full bg-cream-200 px-3 py-1 text-xs font-semibold">{{ ucfirst($coffeeShop->status) }}</span></td>
                        <td class="px-5 py-4 align-top"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $coffeeShop->verification_status === 'verified' ? 'bg-success-surface text-success' : ($coffeeShop->verification_status === 'rejected' ? 'bg-danger-surface text-danger' : 'bg-warning-surface text-warning') }}">{{ ucfirst($coffeeShop->verification_status) }}</span></td>
                        <td class="px-5 py-4 align-top">
                            <div class="flex flex-wrap justify-end gap-3">
                                <a href="{{ route('admin.coffee-shops.research.edit', $coffeeShop) }}" class="font-semibold text-leaf-700 underline underline-offset-4">Periksa data</a>
                                <a href="{{ route('admin.coffee-shops.edit', $coffeeShop) }}" class="font-semibold text-coffee-700 underline underline-offset-4">Ubah</a>
                                @if ($coffeeShop->status !== 'archived')
                                    <form method="POST" action="{{ route('admin.coffee-shops.destroy', $coffeeShop) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Arsipkan kedai ini? Data tetap tersimpan sebagai histori.')" class="font-semibold text-danger underline underline-offset-4">Arsipkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-text-secondary">Belum ada kedai. Tambahkan informasi kedai untuk mulai mengelola publikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $coffeeShops->links() }}</div>
</x-admin-layout>

<x-admin-layout title="Ulasan pengunjung">
    @php
        $statusLabels = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
        $statusStyles = ['pending' => 'bg-warning-surface text-warning', 'approved' => 'bg-success-surface text-success', 'rejected' => 'bg-danger-surface text-danger'];
        $totalReviews = (int) $statusCounts->sum();
    @endphp

    <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-leaf-700">Moderasi ulasan</p>
            <h1 class="font-display text-4xl sm:text-5xl">Ulasan pengunjung</h1>
            <p class="mt-4 max-w-2xl leading-7 text-text-secondary">Periksa kritik, saran, dan bintang dari pengunjung sebelum ditampilkan di halaman kedai. Email pengunjung hanya terlihat di panel admin ini.</p>
        </div>
    </div>

    @if (session('status'))
        <p role="status" class="mb-6 rounded-xl bg-success-surface p-4 text-sm text-success">{{ session('status') }}</p>
    @endif

    <nav aria-label="Filter status ulasan" class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.reviews.index') }}" class="inline-flex min-h-11 items-center rounded-xl px-4 py-2 text-sm font-semibold {{ $currentStatus === null ? 'bg-coffee-900 text-cream-50' : 'border border-coffee-700 text-coffee-700 hover:bg-cream-200' }}">
            Semua ({{ $totalReviews }})
        </a>
        @foreach ($statusLabels as $value => $label)
            <a href="{{ route('admin.reviews.index', ['status' => $value]) }}" class="inline-flex min-h-11 items-center rounded-xl px-4 py-2 text-sm font-semibold {{ $currentStatus === $value ? 'bg-coffee-900 text-cream-50' : 'border border-coffee-700 text-coffee-700 hover:bg-cream-200' }}">
                {{ $label }} ({{ (int) ($statusCounts[$value] ?? 0) }})
            </a>
        @endforeach
    </nav>

    <div class="space-y-4">
        @forelse ($reviews as $review)
            @php
                $shop = $review->coffeeShop;
            @endphp
            <article class="rounded-[20px] border border-border bg-cream-100 p-6" aria-labelledby="review-{{ $review->id }}-name">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 id="review-{{ $review->id }}-name" class="font-display text-2xl">{{ $review->name }}</h2>
                        <p class="mt-1 break-words text-sm text-text-secondary">
                            {{ $review->email }}
                            @if ($shop)
                                · {{ $shop->name }}@if ($shop->district) · {{ $shop->district->name }}@endif
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-terracotta-100 px-3 py-1 text-xs font-semibold text-coffee-700" aria-label="Bintang {{ $review->rating }} dari 5">★ {{ $review->rating }}/5</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$review->status] ?? 'bg-cream-200 text-text-secondary' }}">{{ $statusLabels[$review->status] ?? $review->status }}</span>
                    </div>
                </div>

                <div class="mt-4 grid gap-4 lg:grid-cols-2">
                    <div class="rounded-xl bg-cream-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-leaf-700">Komentar / kritik</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-text-secondary">{{ $review->comment }}</p>
                    </div>
                    <div class="rounded-xl bg-cream-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-leaf-700">Saran</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-text-secondary">{{ $review->suggestion ?: 'Tidak ada saran.' }}</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
                    <p class="text-xs text-text-secondary">
                        Dikirim {{ $review->created_at?->format('d/m/Y H:i') }}
                        @if ($review->moderated_at)
                            · Diperiksa {{ $review->moderated_at->format('d/m/Y H:i') }}@if ($review->moderator) oleh {{ $review->moderator->name }}@endif
                        @endif
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @if ($review->status !== 'approved')
                            <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="min-h-11 rounded-xl bg-coffee-900 px-4 py-2 text-sm font-semibold text-cream-50 hover:bg-coffee-700">Setujui</button>
                            </form>
                        @endif
                        @if ($review->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="min-h-11 rounded-xl border border-danger px-4 py-2 text-sm font-semibold text-danger hover:bg-danger-surface">Tolak</button>
                            </form>
                        @endif
                        @if ($review->status !== 'pending')
                            <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="min-h-11 rounded-xl border border-coffee-700 px-4 py-2 text-sm font-semibold text-coffee-700 hover:bg-cream-200">Tandai menunggu</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-[20px] border border-dashed border-border bg-cream-100 p-8 text-center text-text-secondary">
                Belum ada ulasan pengunjung{{ $currentStatus ? ' dengan status ini' : '' }}.
            </p>
        @endforelse
    </div>

    <div class="mt-6">{{ $reviews->links() }}</div>
</x-admin-layout>

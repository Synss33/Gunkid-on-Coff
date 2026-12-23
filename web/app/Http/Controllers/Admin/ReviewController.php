<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateReviewRequest;
use App\Models\CoffeeShopReview;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $currentStatus = in_array($statusFilter, ['pending', 'approved', 'rejected'], true) ? $statusFilter : null;

        $reviews = CoffeeShopReview::query()
            ->with(['coffeeShop.district', 'moderator'])
            ->when($currentStatus !== null, fn ($query) => $query->where('status', $currentStatus))
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'currentStatus' => $currentStatus,
            'statusCounts' => CoffeeShopReview::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function update(ModerateReviewRequest $request, CoffeeShopReview $review): RedirectResponse
    {
        $oldStatus = $review->status;
        $newStatus = $request->validated('status');

        $review->update([
            'status' => $newStatus,
            'moderated_by' => $newStatus === 'pending' ? null : $request->user()->id,
            'moderated_at' => $newStatus === 'pending' ? null : now(),
        ]);

        $this->auditLogger->record('review.moderated', $review, ['status' => $oldStatus], ['status' => $newStatus]);

        return back()->with('status', match ($newStatus) {
            'approved' => 'Ulasan disetujui dan akan tampil di halaman kedai.',
            'rejected' => 'Ulasan ditolak dan tidak ditampilkan di halaman kedai.',
            default => 'Ulasan dikembalikan ke antrean pemeriksaan.',
        });
    }
}

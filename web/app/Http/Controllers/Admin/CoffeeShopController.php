<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CoffeeShopRequest;
use App\Models\CoffeeShop;
use App\Models\CoffeeShopSource;
use App\Models\District;
use App\Services\Audit\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CoffeeShopController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(): View
    {
        return view('admin.coffee-shops.index', [
            'coffeeShops' => CoffeeShop::query()->with('district')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.coffee-shops.create', ['districts' => District::query()->orderBy('name')->get()]);
    }

    public function store(CoffeeShopRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $coffeeShop = DB::transaction(function () use ($data): CoffeeShop {
            $coffeeShop = CoffeeShop::create($data);
            CoffeeShopSource::create([
                'coffee_shop_id' => $coffeeShop->id,
                'source_type' => $coffeeShop->is_demo ? 'demo' : 'admin_input',
                'captured_at' => now(),
                'notes' => 'Informasi kedai dimasukkan oleh admin.',
            ]);

            return $coffeeShop;
        });
        $this->auditLogger->record('coffee_shop.created', $coffeeShop, newValues: $coffeeShop->only(['name', 'status', 'verification_status', 'is_demo']));

        return to_route('admin.coffee-shops.index')->with('status', 'Data kedai berhasil ditambahkan.');
    }

    public function edit(CoffeeShop $coffeeShop): View
    {
        return view('admin.coffee-shops.edit', [
            'coffeeShop' => $coffeeShop,
            'districts' => District::query()->orderBy('name')->get(),
        ]);
    }

    public function update(CoffeeShopRequest $request, CoffeeShop $coffeeShop): RedirectResponse
    {
        $oldValues = $coffeeShop->only(['name', 'status', 'verification_status', 'is_demo']);
        $coffeeShop->update($this->prepareData($request->validated(), $coffeeShop));
        $this->auditLogger->record('coffee_shop.updated', $coffeeShop, oldValues: $oldValues, newValues: $coffeeShop->fresh()->only(array_keys($oldValues)));

        return to_route('admin.coffee-shops.index')->with('status', 'Data kedai berhasil diperbarui.');
    }

    public function destroy(CoffeeShop $coffeeShop): RedirectResponse
    {
        $oldValues = $coffeeShop->only(['name', 'status']);
        $coffeeShop->update(['status' => 'archived']);
        $this->auditLogger->record('coffee_shop.archived', $coffeeShop, oldValues: $oldValues, newValues: ['status' => 'archived']);

        return to_route('admin.coffee-shops.index')->with('status', 'Kedai diarsipkan.');
    }

    /** @param array<string, mixed> $data */
    private function prepareData(array $data, ?CoffeeShop $coffeeShop = null): array
    {
        $data['slug'] = $coffeeShop?->slug ?? $this->uniqueSlug((string) $data['name']);
        $data['is_demo'] = $coffeeShop?->is_demo ?? false;

        if ($data['verification_status'] === 'verified') {
            $data['verified_by'] = auth()->id();
            $data['verified_on'] = now()->toDateString();
        } else {
            $data['verified_by'] = null;
            $data['verified_on'] = null;
        }

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'kedai';
        $slug = $base;
        $counter = 2;

        while (CoffeeShop::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

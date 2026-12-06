<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Support\AuditTrail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(array_keys(Asset::TYPES))],
            'status' => ['nullable', Rule::in(array_keys(Asset::STATUSES))],
            'expiry' => ['nullable', Rule::in(['soon', 'expired'])],
            'expiry_type' => ['nullable', Rule::in(['warranty', 'subscription'])],
            'days' => ['nullable', Rule::in(['30', '60', '90'])],
            'asset_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $today = Carbon::today()->toDateString();
        $days = (int) ($filters['days'] ?? 30);
        $limit = Carbon::today()->addDays($days)->toDateString();

        // When no specific kind is selected, a matching warranty OR subscription
        // is sufficient. All dashboard deep links use the same date boundaries.
        $expiryColumns = match ($filters['expiry_type'] ?? null) {
            'warranty' => ['warranty_end'],
            'subscription' => ['subscription_end'],
            default => ['warranty_end', 'subscription_end'],
        };

        $assets = Asset::query()
            ->when($filters['asset_id'] ?? null, fn ($q, $id) => $q->whereKey($id))
            ->when($filters['q'] ?? null, function ($query, $search): void {
                $query->where(function ($q) use ($search): void {
                    foreach (['asset_code', 'name', 'brand', 'model', 'serial_number', 'location', 'assigned_to'] as $column) {
                        $q->orWhere($column, 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($filters['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when(! isset($filters['expiry']) && isset($filters['expiry_type']), fn ($q) => $q->whereNotNull($expiryColumns[0]))
            ->when($filters['expiry'] ?? null, function ($q, $expiry) use ($today, $limit, $expiryColumns): void {
                $q->where('status', '!=', 'retired')->where(function ($inner) use ($expiry, $today, $limit, $expiryColumns): void {
                    foreach ($expiryColumns as $column) {
                        if ($expiry === 'expired') {
                            $inner->orWhereDate($column, '<', $today);
                        } else {
                            $inner->orWhereBetween($column, [$today, $limit]);
                        }
                    }
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('assets.index', compact('assets', 'filters', 'days'));
    }

    public function create(): View
    {
        return view('assets.create', ['asset' => new Asset]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        $asset = DB::transaction(function () use ($request, $data): Asset {
            $asset = Asset::create($data);
            AuditTrail::record($request, 'created', 'asset', $asset->id, $asset->asset_code, [], AuditTrail::assetSnapshot($asset));

            return $asset;
        });

        return redirect()->route('assets.show', $asset)->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset): View
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $data = $this->validated($request, $asset);
        DB::transaction(function () use ($request, $asset, $data): void {
            $before = AuditTrail::assetSnapshot($asset);
            $asset->update($data);
            AuditTrail::record($request, 'updated', 'asset', $asset->id, $asset->asset_code, $before, AuditTrail::assetSnapshot($asset));
        });

        return redirect()->route('assets.show', $asset)->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Request $request, Asset $asset): RedirectResponse
    {
        DB::transaction(function () use ($request, $asset): void {
            $before = AuditTrail::assetSnapshot($asset);
            AuditTrail::record($request, 'deleted', 'asset', $asset->id, $asset->asset_code, $before);
            $asset->delete();
        });

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    private function validated(Request $request, ?Asset $asset = null): array
    {
        return $request->validate([
            'asset_code' => ['required', 'string', 'max:50', Rule::unique('assets', 'asset_code')->ignore($asset?->id)],
            'name' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(array_keys(Asset::TYPES))],
            'category' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:120'],
            'vendor' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'status' => ['required', Rule::in(array_keys(Asset::STATUSES))],
            'warranty_start' => ['nullable', 'date'],
            'warranty_end' => array_merge(['nullable', 'date'], $request->filled('warranty_start') ? ['after_or_equal:warranty_start'] : []),
            'subscription_start' => ['nullable', 'date'],
            'subscription_end' => array_merge(['nullable', 'date'], $request->filled('subscription_start') ? ['after_or_equal:subscription_start'] : []),
            'subscription_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}

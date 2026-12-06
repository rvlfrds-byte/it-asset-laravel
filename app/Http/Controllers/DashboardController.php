<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $days = (int) $request->query('days', 30);
        if (! in_array($days, [30, 60, 90], true)) {
            $days = 30;
        }

        $today = Carbon::today();
        $dateFrom = $today->toDateString();
        $dateTo = $today->copy()->addDays($days)->toDateString();
        $active = fn () => Asset::query()->where('status', '!=', 'retired');

        $expiringWarrantyCount = $active()->whereBetween('warranty_end', [$dateFrom, $dateTo])->count();
        $expiringSubscriptionCount = $active()->whereBetween('subscription_end', [$dateFrom, $dateTo])->count();
        $expiredWarrantyCount = $active()->whereDate('warranty_end', '<', $dateFrom)->count();
        $expiredSubscriptionCount = $active()->whereDate('subscription_end', '<', $dateFrom)->count();

        $upcoming = $this->eventsFor('warranty_end', 'Warranty', $dateFrom, $dateTo)
            ->concat($this->eventsFor('subscription_end', 'Subscription', $dateFrom, $dateTo))
            ->sortBy('timestamp')->take(12)->values();

        $expired = $this->eventsFor('warranty_end', 'Warranty', null, $dateFrom)
            ->concat($this->eventsFor('subscription_end', 'Subscription', null, $dateFrom))
            ->sortByDesc('timestamp')->take(8)->values();

        $statusCounts = Asset::query()->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');
        $typeCounts = Asset::query()->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')->pluck('total', 'type');

        return view('dashboard.index', [
            'days' => $days,
            'totalAssets' => Asset::count(),
            'activeAssets' => $active()->count(),
            'expiringCount' => $expiringWarrantyCount + $expiringSubscriptionCount,
            'expiredCount' => $expiredWarrantyCount + $expiredSubscriptionCount,
            'upcoming' => $upcoming,
            'expired' => $expired,
            'statusCounts' => $statusCounts,
            'typeCounts' => $typeCounts,
        ]);
    }

    /** @return Collection<int, array<string, mixed>> */
    private function eventsFor(string $column, string $label, ?string $from, string $until): Collection
    {
        return Asset::query()->where('status', '!=', 'retired')
            ->when($from !== null,
                fn ($q) => $q->whereBetween($column, [$from, $until]),
                fn ($q) => $q->whereDate($column, '<', $until))
            ->orderBy($column, $from === null ? 'desc' : 'asc')
            ->limit(15)->get()
            ->map(function ( $asset) use ($column, $label): array {
                $date = $asset->{$column};
                return [
                    'asset' => $asset,
                    'type' => $label,
                    'date' => $date,
                    'timestamp' => $date->timestamp,
                    'days' => (int) Carbon::today()->diffInDays($date->copy()->startOfDay(), false),
                ];
            });
    }
}

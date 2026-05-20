<?php

namespace App\Services;

use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CouponService
{
    /**
     * Sync expired status for all user coupons.
     */
    public function syncStatusesForUser(string $userId): void
    {
        Coupon::where('user_id', $userId)->get()->each(function (Coupon $coupon) {
            $status = Coupon::resolveStatus($coupon->expiry_date);
            if ($coupon->status !== $status) {
                $coupon->update(['status' => $status]);
            }
        });
    }

    /**
     * Dashboard statistics for the authenticated user.
     */
    public function getDashboardStats(string $userId): array
    {
        $this->syncStatusesForUser($userId);

        $base = Coupon::where('user_id', $userId);
        $total = (clone $base)->count();
        $active = (clone $base)->where('status', 'active')->count();
        $expired = (clone $base)->where('status', 'expired')->count();

        $warningDays = config('coupon.expiry_warning_days', 7);
        $expiringSoon = (clone $base)->where('status', 'active')->get()->filter(
            fn (Coupon $c) => $c->isExpiringSoon($warningDays)
        )->count();

        $categoryStats = (clone $base)->get()
            ->groupBy('category')
            ->map(fn ($group) => $group->count())
            ->sortDesc();

        $recent = Coupon::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $expiringCoupons = Coupon::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->filter(fn (Coupon $c) => $c->isExpiringSoon($warningDays))
            ->take(5);

        $activeCoupons = Coupon::where('user_id', $userId)
            ->where('status', 'active')
            ->whereNull('used_at')
            ->get();

        $totalSavings = $activeCoupons->sum(fn (Coupon $c) => $c->estimatedSavings());
        $avgDealScore = $activeCoupons->isEmpty()
            ? 0
            : (int) round($activeCoupons->avg(fn (Coupon $c) => $c->dealScore()));

        $bestPick = $activeCoupons->sortByDesc(fn (Coupon $c) => $c->dealScore())->first();

        $favoritesCount = Coupon::where('user_id', $userId)->where('is_favorite', true)->count();
        $usedCount = Coupon::where('user_id', $userId)->whereNotNull('used_at')->count();

        $expiryTimeline = $activeCoupons
            ->sortBy('expiry_date')
            ->take(8)
            ->values();

        $savingsByCategory = $activeCoupons
            ->groupBy('category')
            ->map(fn ($group) => $group->sum(fn (Coupon $c) => $c->estimatedSavings()))
            ->sortDesc();

        return compact(
            'total',
            'active',
            'expired',
            'expiringSoon',
            'categoryStats',
            'recent',
            'expiringCoupons',
            'totalSavings',
            'avgDealScore',
            'bestPick',
            'favoritesCount',
            'usedCount',
            'expiryTimeline',
            'savingsByCategory'
        );
    }

    /**
     * Insights & analytics data for the Smart Insights page.
     */
    public function getInsights(string $userId): array
    {
        $this->syncStatusesForUser($userId);

        $all = Coupon::where('user_id', $userId)->get();
        $active = $all->where('status', 'active')->whereNull('used_at');

        $leaderboard = $active->sortByDesc(fn (Coupon $c) => $c->dealScore())->take(10)->values();

        $totalSaved = $all->whereNotNull('used_at')->sum(fn (Coupon $c) => $c->estimatedSavings());
        $potentialSavings = $active->sum(fn (Coupon $c) => $c->estimatedSavings());

        $categoryBreakdown = $active->groupBy('category')->map(function ($group, $cat) {
            return [
                'count' => $group->count(),
                'savings' => $group->sum(fn (Coupon $c) => $c->estimatedSavings()),
                'avg_score' => (int) round($group->avg(fn (Coupon $c) => $c->dealScore())),
            ];
        })->sortByDesc('savings');

        return compact('leaderboard', 'totalSaved', 'potentialSavings', 'categoryBreakdown', 'all');
    }

    /**
     * Paginated coupon listing with filters.
     */
    public function listForUser(
        string $userId,
        ?string $search = null,
        ?string $category = null,
        ?string $sort = 'expiry_date',
        string $direction = 'asc',
        int $perPage = 12
    ): LengthAwarePaginator {
        $this->syncStatusesForUser($userId);

        $query = Coupon::where('user_id', $userId);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        if (request()->boolean('wallet')) {
            $query->where('is_favorite', true);
        }

        if (request()->get('filter') === 'used') {
            $query->whereNotNull('used_at');
        } elseif (request()->get('filter') !== 'all') {
            $query->whereNull('used_at');
        }

        $allowedSorts = ['expiry_date', 'created_at', 'title', 'discount_percentage'];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'expiry_date';
        $direction = $direction === 'desc' ? 'desc' : 'asc';

        return $query->orderBy($sort, $direction)->paginate($perPage)->withQueryString();
    }

    public function categoryNames(): array
    {
        return array_keys(config('coupon.categories', []));
    }
}

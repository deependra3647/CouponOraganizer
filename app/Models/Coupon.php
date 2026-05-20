<?php

namespace App\Models;

use Carbon\Carbon;
use MongoDB\Laravel\Eloquent\Model;

class Coupon extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'coupons';

    protected $fillable = [
        'user_id',
        'title',
        'code',
        'brand',
        'category',
        'expiry_date',
        'description',
        'image',
        'discount_percentage',
        'status',
        'estimated_value',
        'is_favorite',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'datetime',
            'discount_percentage' => 'float',
            'estimated_value' => 'float',
            'is_favorite' => 'boolean',
            'used_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Resolve active/expired status from expiry date.
     */
    public static function resolveStatus(Carbon|string $expiryDate): string
    {
        $date = $expiryDate instanceof Carbon ? $expiryDate : Carbon::parse($expiryDate);

        return $date->endOfDay()->isPast() ? 'expired' : 'active';
    }

    public function refreshStatus(): void
    {
        $this->status = self::resolveStatus($this->expiry_date);
        $this->save();
    }

    public function daysRemaining(): int
    {
        return (int) now()->startOfDay()->diffInDays(
            Carbon::parse($this->expiry_date)->startOfDay(),
            false
        );
    }

    public function isExpiringSoon(int $withinDays = 7): bool
    {
        $days = $this->daysRemaining();

        return $this->status === 'active' && $days >= 0 && $days <= $withinDays;
    }

    public function categoryMeta(): array
    {
        $categories = config('coupon.categories', []);

        return $categories[$this->category] ?? [
            'icon' => 'bi-tag-fill',
            'color' => '#6366f1',
            'gradient' => 'linear-gradient(135deg, #6366f1 0%, #818cf8 100%)',
        ];
    }

    /**
     * Smart Deal Score (0–100): blends discount strength + expiry urgency.
     * Unique ranking so users know which coupon to use first.
     */
    public function dealScore(): int
    {
        if ($this->status === 'expired' || $this->isUsed()) {
            return 0;
        }

        $discountScore = min(100, (float) $this->discount_percentage * 1.2);
        $days = max(0, $this->daysRemaining());
        $urgencyScore = $days <= 3 ? 100 : ($days <= 7 ? 80 : ($days <= 30 ? 50 : 30));

        return (int) round(($discountScore * 0.6) + ($urgencyScore * 0.4));
    }

    public function dealScoreLabel(): string
    {
        $score = $this->dealScore();

        return match (true) {
            $score >= 85 => 'Hot Deal',
            $score >= 65 => 'Great Pick',
            $score >= 45 => 'Good Value',
            $score > 0 => 'Standard',
            default => 'Inactive',
        };
    }

    /**
     * Potential savings in currency (estimated cart value × discount %).
     */
    public function estimatedSavings(): float
    {
        $value = (float) ($this->estimated_value ?? 0);
        if ($value <= 0) {
            return 0;
        }

        return round($value * ((float) $this->discount_percentage / 100), 2);
    }

    public function isUsed(): bool
    {
        return $this->used_at !== null;
    }

    public function isFavorite(): bool
    {
        return (bool) $this->is_favorite;
    }

    public function qrCodeUrl(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data='.urlencode($this->code);
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\CouponService;
use Illuminate\Support\Facades\Auth;

class InsightsController extends Controller
{
    public function __construct(
        protected CouponService $couponService
    ) {}

    /**
     * Smart Insights — savings analytics & deal leaderboard (USP).
     */
    public function index()
    {
        $insights = $this->couponService->getInsights((string) Auth::id());

        return view('insights.index', $insights);
    }
}

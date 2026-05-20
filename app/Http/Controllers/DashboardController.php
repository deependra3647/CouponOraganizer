<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CouponService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected CouponService $couponService
    ) {}

    public function index()
    {
        $userId = (string) Auth::id();
        $stats = $this->couponService->getDashboardStats($userId);
        $categories = Category::all();
        $categoryConfig = config('coupon.categories', []);

        return view('dashboard.index', array_merge($stats, [
            'categories' => $categories,
            'categoryConfig' => $categoryConfig,
        ]));
    }
}

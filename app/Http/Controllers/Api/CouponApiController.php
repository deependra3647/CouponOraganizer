<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CouponApiController extends Controller
{
    public function __construct(
        protected CouponService $couponService
    ) {}

    /**
     * GET /api/coupons — list all coupons for authenticated user.
     */
    public function index(Request $request)
    {
        $this->couponService->syncStatusesForUser((string) Auth::id());

        $query = Coupon::where('user_id', (string) Auth::id());

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $coupons = $query->orderBy('expiry_date', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $coupons,
            'count' => $coupons->count(),
        ]);
    }

    /**
     * POST /api/coupons — create coupon.
     */
    public function store(Request $request)
    {
        $data = $this->validateCoupon($request);
        $data['user_id'] = (string) Auth::id();
        $data['status'] = Coupon::resolveStatus($data['expiry_date']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('coupons', 'public');
        }

        $coupon = Coupon::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Coupon created.',
            'data' => $coupon,
        ], 201);
    }

    /**
     * PUT/PATCH /api/coupons/{id} — update coupon.
     */
    public function update(Request $request, string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);
        $data = $this->validateCoupon($request);
        $data['status'] = Coupon::resolveStatus($data['expiry_date']);

        if ($request->hasFile('image')) {
            if ($coupon->image) {
                Storage::disk('public')->delete($coupon->image);
            }
            $data['image'] = $request->file('image')->store('coupons', 'public');
        }

        $coupon->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Coupon updated.',
            'data' => $coupon->fresh(),
        ]);
    }

    /**
     * DELETE /api/coupons/{id}
     */
    public function destroy(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);

        if ($coupon->image) {
            Storage::disk('public')->delete($coupon->image);
        }

        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coupon deleted.',
        ]);
    }

    /**
     * GET /api/coupons/category/{category}
     */
    public function byCategory(string $category)
    {
        $categories = $this->couponService->categoryNames();

        if (! in_array($category, $categories, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid category.',
            ], 422);
        }

        $coupons = Coupon::where('user_id', (string) Auth::id())
            ->where('category', $category)
            ->orderBy('expiry_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'data' => $coupons,
            'count' => $coupons->count(),
        ]);
    }

    protected function findUserCoupon(string $id): Coupon
    {
        return Coupon::where('user_id', (string) Auth::id())
            ->where('_id', $id)
            ->firstOrFail();
    }

    protected function validateCoupon(Request $request): array
    {
        $categories = $this->couponService->categoryNames();

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in($categories)],
            'expiry_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'discount_percentage' => ['required', 'numeric', 'min:1', 'max:100'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Services\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function __construct(
        protected CouponService $couponService
    ) {}

    public function index(Request $request)
    {
        $coupons = $this->couponService->listForUser(
            (string) Auth::id(),
            $request->get('search'),
            $request->get('category'),
            $request->get('sort', 'expiry_date'),
            $request->get('direction', 'asc')
        );

        return view('coupons.index', [
            'coupons' => $coupons,
            'categories' => $this->couponService->categoryNames(),
            'filters' => $request->only(['search', 'category', 'sort', 'direction']),
        ]);
    }

    public function expired(Request $request)
    {
        $this->couponService->syncStatusesForUser((string) Auth::id());

        $coupons = Coupon::where('user_id', (string) Auth::id())
            ->where('status', 'expired')
            ->when($request->get('search'), function ($q, $search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%");
                });
            })
            ->orderBy('expiry_date', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('coupons.expired', compact('coupons'));
    }

    /**
     * Pinned favorites — "Wallet" view (USP).
     */
    public function wallet(Request $request)
    {
        $request->merge(['wallet' => true]);
        $coupons = $this->couponService->listForUser(
            (string) Auth::id(),
            $request->get('search'),
            $request->get('category'),
            $request->get('sort', 'expiry_date'),
            $request->get('direction', 'asc')
        );

        return view('coupons.wallet', [
            'coupons' => $coupons,
            'categories' => $this->couponService->categoryNames(),
            'filters' => $request->only(['search', 'category', 'sort', 'direction']),
        ]);
    }

    public function toggleFavorite(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);
        $pin = ! $coupon->is_favorite;
        $coupon->update(['is_favorite' => $pin]);

        return back()->with('success', $pin
            ? 'Coupon pinned to your wallet!'
            : 'Coupon removed from wallet.');
    }

    public function markUsed(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);

        if ($coupon->isUsed()) {
            $coupon->update(['used_at' => null]);

            return back()->with('success', 'Coupon marked as unused.');
        }

        $coupon->update(['used_at' => now()]);

        return back()->with('success', 'Coupon marked as used — savings recorded!');
    }

    public function create()
    {
        return view('coupons.create', [
            'categories' => $this->couponService->categoryNames(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCoupon($request);
        $data['user_id'] = (string) Auth::id();
        $data['status'] = Coupon::resolveStatus($data['expiry_date']);
        $data['image'] = $this->handleImageUpload($request);
        $data['is_favorite'] = $request->boolean('is_favorite');

        Coupon::create($data);

        return redirect()->route('coupons.index')
            ->with('success', 'Coupon added successfully!');
    }

    public function show(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);
        $coupon->refreshStatus();

        return view('coupons.show', compact('coupon'));
    }

    public function edit(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);

        return view('coupons.edit', [
            'coupon' => $coupon,
            'categories' => $this->couponService->categoryNames(),
        ]);
    }

    public function update(Request $request, string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);
        $data = $this->validateCoupon($request, $coupon->_id);
        $data['status'] = Coupon::resolveStatus($data['expiry_date']);

        if ($request->hasFile('image')) {
            if ($coupon->image) {
                Storage::disk('public')->delete($coupon->image);
            }
            $data['image'] = $this->handleImageUpload($request);
        } else {
            unset($data['image']);
        }

        $data['is_favorite'] = $request->boolean('is_favorite');

        $coupon->update($data);

        return redirect()->route('coupons.show', $coupon->_id)
            ->with('success', 'Coupon updated successfully!');
    }

    public function destroy(string $coupon)
    {
        $coupon = $this->findUserCoupon($coupon);

        if ($coupon->image) {
            Storage::disk('public')->delete($coupon->image);
        }

        $coupon->delete();

        return redirect()->route('coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }

    protected function findUserCoupon(string $id): Coupon
    {
        return Coupon::where('user_id', (string) Auth::id())
            ->where('_id', $id)
            ->firstOrFail();
    }

    protected function validateCoupon(Request $request, ?string $couponId = null): array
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
            'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'is_favorite' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ], [
            'title.required' => 'Coupon title is required.',
            'code.required' => 'Coupon code is required.',
            'category.in' => 'Please select a valid category.',
            'image.image' => 'Upload must be a valid image file.',
            'image.max' => 'Image must not exceed 2MB.',
        ]);
    }

    protected function handleImageUpload(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('coupons', 'public');
    }
}

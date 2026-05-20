@php $coupon = $coupon ?? null; @endphp

<div class="dco-form-row">
    <div class="dco-form-group">
        <label class="dco-label" for="title">Coupon Title *</label>
        <input type="text" id="title" name="title" class="dco-input" value="{{ old('title', $coupon->title ?? '') }}" required>
        @error('title')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
    <div class="dco-form-group">
        <label class="dco-label" for="code">Coupon Code *</label>
        <input type="text" id="code" name="code" class="dco-input" value="{{ old('code', $coupon->code ?? '') }}" required>
        @error('code')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
</div>

<div class="dco-form-row">
    <div class="dco-form-group">
        <label class="dco-label" for="brand">Brand / Store *</label>
        <input type="text" id="brand" name="brand" class="dco-input" value="{{ old('brand', $coupon->brand ?? '') }}" required>
        @error('brand')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
    <div class="dco-form-group">
        <label class="dco-label" for="category">Category *</label>
        <select id="category" name="category" class="dco-select" required>
            <option value="">Select category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $coupon->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
</div>

<div class="dco-form-row">
    <div class="dco-form-group">
        <label class="dco-label" for="expiry_date">Expiry Date *</label>
        <input type="date" id="expiry_date" name="expiry_date" class="dco-input"
               value="{{ old('expiry_date', isset($coupon) ? $coupon->expiry_date?->format('Y-m-d') : '') }}" required>
        @error('expiry_date')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
    <div class="dco-form-group">
        <label class="dco-label" for="discount_percentage">Discount % *</label>
        <input type="number" id="discount_percentage" name="discount_percentage" class="dco-input" min="1" max="100" step="0.01"
               value="{{ old('discount_percentage', $coupon->discount_percentage ?? '') }}" required>
        @error('discount_percentage')<div class="dco-error">{{ $message }}</div>@enderror
    </div>
</div>

<div class="dco-form-row">
    <div class="dco-form-group">
        <label class="dco-label" for="estimated_value">Estimated cart value ($)</label>
        <input type="number" id="estimated_value" name="estimated_value" class="dco-input" min="0" step="0.01"
               value="{{ old('estimated_value', $coupon->estimated_value ?? '') }}"
               placeholder="e.g. 100 — powers Savings Vault">
        @error('estimated_value')<div class="dco-error">{{ $message }}</div>@enderror
        <p class="text-muted mt-1 mb-0" style="font-size:0.75rem;">Optional. Used to calculate your potential savings.</p>
    </div>
    <div class="dco-form-group d-flex align-items-end">
        <label class="d-flex align-items-center gap-2 mb-2" style="cursor:pointer;">
            <input type="checkbox" name="is_favorite" value="1" class="form-check-input"
                @checked(old('is_favorite', $coupon->is_favorite ?? false))>
            <span class="dco-label mb-0"><i class="bi bi-wallet2 text-warning"></i> Pin to Wallet</span>
        </label>
    </div>
</div>

<div class="dco-form-group">
    <label class="dco-label" for="description">Description</label>
    <textarea id="description" name="description" class="dco-textarea" rows="4">{{ old('description', $coupon->description ?? '') }}</textarea>
    @error('description')<div class="dco-error">{{ $message }}</div>@enderror
</div>

<div class="dco-form-group">
    <label class="dco-label" for="image">Coupon Image</label>
    <input type="file" id="image" name="image" class="dco-input" accept="image/*">
    @if(isset($coupon) && $coupon->image)
        <p class="mt-2 mb-0" style="font-size:0.8rem;color:var(--dco-muted);">
            Current: <a href="{{ asset('storage/'.$coupon->image) }}" target="_blank">View image</a>
        </p>
    @endif
    @error('image')<div class="dco-error">{{ $message }}</div>@enderror
</div>

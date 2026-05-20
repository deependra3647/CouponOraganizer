@extends('layouts.app')

@section('title', 'Edit Coupon')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<a href="{{ route('coupons.index') }}">Coupons</a>
<span>/</span>
<a href="{{ route('coupons.show', $coupon->_id) }}">{{ Str::limit($coupon->title, 20) }}</a>
<span>/</span>
<span class="active">Edit</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Edit Coupon</h1>
        <p class="dco-page-sub">Update details for {{ $coupon->title }}</p>
    </div>
</div>

<div class="dco-panel" style="max-width:800px;">
    <div class="dco-panel-body">
        <form action="{{ route('coupons.update', $coupon->_id) }}" method="POST" enctype="multipart/form-data" data-loading>
            @csrf
            @method('PUT')
            @include('coupons._form', ['coupon' => $coupon])
            <div class="d-flex gap-2 mt-3 flex-wrap">
                <button type="submit" class="dco-btn dco-btn-primary"><i class="bi bi-check-lg"></i> Update Coupon</button>
                <a href="{{ route('coupons.show', $coupon->_id) }}" class="dco-btn dco-btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

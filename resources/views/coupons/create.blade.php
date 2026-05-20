@extends('layouts.app')

@section('title', 'Add Coupon')

@section('breadcrumb')
<a href="{{ route('dashboard') }}">Dashboard</a>
<span>/</span>
<a href="{{ route('coupons.index') }}">Coupons</a>
<span>/</span>
<span class="active">Add</span>
@endsection

@section('content')
<div class="dco-page-header">
    <div>
        <h1 class="dco-page-title">Add New Coupon</h1>
        <p class="dco-page-sub">Capture deal details before they expire.</p>
    </div>
</div>

<div class="dco-panel" style="max-width:800px;">
    <div class="dco-panel-body">
        <form action="{{ route('coupons.store') }}" method="POST" enctype="multipart/form-data" data-loading>
            @csrf
            @include('coupons._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="dco-btn dco-btn-primary"><i class="bi bi-check-lg"></i> Save Coupon</button>
                <a href="{{ route('coupons.index') }}" class="dco-btn dco-btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

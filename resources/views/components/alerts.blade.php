@if(session('success'))
    <div class="dco-alert dco-alert-success" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="dco-alert dco-alert-error" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="dco-alert dco-alert-error" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

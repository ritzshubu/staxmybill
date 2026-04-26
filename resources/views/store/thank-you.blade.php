@extends('layouts.store')

@section('content')
@php
  $currency = $s->currency_code ?? '$';
  use App\Models\StoreSetting;

  $s = $s ?? StoreSetting::first();
@endphp

<section class="border-bottom bg-gradient-subtle">
  <div class="container py-4 text-center">
    <h1 class="h4 mb-0">{{ __('messages.ThankYou') }}</h1>
  </div>
</section>

<div class="container py-5" id="ty-app">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <div id="ty-empty" class="text-center text-muted d-none">
            <div class="display-6">🛒</div>
            <p class="mt-2">{{ __('messages.NoRecentOrder') }}</p>
            <a href="{{ route('store.shop') }}" class="btn btn-outline-primary">{{ __('messages.GoToShop') }}</a>
          </div>

          <div id="ty-receipt" class="d-none">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
              <div>
                <h5 class="mb-0">{{ __('messages.OrderPlaced') }}</h5>
                <div class="text-muted small" id="ty-date">—</div>
              </div>
              <div class="brand-badge" id="ty-no">#—</div>
            </div>

            <div id="ty-list"></div>

            <hr>

            <div class="d-flex justify-content-between small text-muted">
              <span>{{ __('messages.Subtotal') }}</span>
              <strong id="ty-subtotal">{{ $currency }}0.00</strong>
            </div>
            <div class="d-flex justify-content-between h5 mt-2">
              <span>{{ __('messages.GrandTotal') }}</span>
              <strong id="ty-grand">{{ $currency }}0.00</strong>
            </div>

            <div class="mt-4 d-flex gap-2">
              <a href="{{ route('store.shop') }}" class="btn btn-primary">{{ __('messages.ContinueShopping') }}</a>
              <button class="btn btn-outline-secondary" id="ty-print"><i class="bi bi-printer"></i> {{ __('messages.Print') }}</button>
            </div>
          </div>
        </div>
      </div>

      <div class="small text-muted text-center mt-3">
        {{ __('messages.ReceiptSavedInBrowser') }}
      </div>
    </div>
  </div>
</div>

<script>
window.ThankYouData = {
  currency: @json($currency),
  noimg:    @json(global_asset(upload_path('products') . '/no-image.png')),
  qtyLabel: @json(__('messages.Qty')),
};
</script>
<script src="{{ global_asset('store_files/js/thank-you.js') }}"></script>

@endsection

@extends('layouts.store')

@section('content')
@php
  $currency = $s->currency_code ?? '$';
  use App\Models\StoreSetting;

  $s = $s ?? StoreSetting::first();
  $u = auth('store')->user();
  $client = $u ? $u->client : null;
@endphp

<section class="border-bottom bg-gradient-subtle">
  <div class="container py-4">
    <h1 class="h4 mb-0">{{ __('messages.Checkout') }}</h1>
  </div>
</section>

<div class="container py-4" id="checkout-app">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          @if ($client)
          <h5 class="mb-3">{{ __('messages.Shipping') }}</h5>
          <div class="small mb-3">
            <div class="mb-1"><i class="bi bi-person me-1"></i> {{ $client->name }}</div>
            <div class="mb-1"><i class="bi bi-telephone me-1"></i> {{ $client->phone }}</div>
            <div><i class="bi bi-geo-alt me-1"></i> {{ $client->adresse }}</div>
          </div>
          <hr>
          @endif

          <h5 class="mb-3">{{ __('messages.OrderSummary') }}</h5>

          <div id="summary-empty" class="text-center text-muted py-4 d-none">
            <div class="display-6">🛒</div>
            <p class="mt-2">{{ __('messages.YourCartIsEmpty') }}</p>
            <a href="{{ route('store.shop') }}" class="btn btn-outline-primary">{{ __('messages.GoToShop') }}</a>
          </div>

          <div id="summary-list"></div>

          <hr>

          <div class="d-flex justify-content-between small text-muted">
            <span>{{ __('messages.Subtotal') }}</span>
            <strong id="sum-subtotal">{{ $currency }}0.00</strong>
          </div>
          <div class="d-flex justify-content-between h5 mt-2">
            <span>{{ __('messages.GrandTotal') }}</span>
            <strong id="sum-grand">{{ $currency }}0.00</strong>
          </div>

          <div class="mt-3">
            <button class="btn btn-primary w-100 btn-lg" id="btnPlaceOrder">{{ __('messages.PlaceOrder') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
window.CheckoutData = {
  currency:            @json($currency),
  noimg:               @json(global_asset(upload_path('products') . '/no-image.png')),
  remove:              @json(__('messages.Remove')),
  thankyouUrl:         '{{ url('/online_store/thank-you') }}',
  createUrl:           '{{ route('store.orders.store') }}',
  cartEmpty:           '{{ __("messages.YourCartIsEmpty") }}',
  couldNotPlaceOrder:  '{{ __("messages.CouldNotPlaceOrder") }}',
  insufficientStockFor:'{{ __("messages.InsufficientStockFor") }}',
  available:           '{{ __("messages.Available") }}',
  required:            '{{ __("messages.Required") }}',
};
</script>
<script src="{{ global_asset('store_files/js/checkout.js') }}"></script>
@endsection

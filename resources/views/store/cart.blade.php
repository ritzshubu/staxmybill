@extends('layouts.store')

@section('content')
<section class="border-bottom bg-gradient-subtle">
  <div class="container py-4">
    <h1 class="h3 mb-0">{{ __('messages.YourCart') }}</h1>
  </div>
</section>

<div class="container py-4" id="cart-page">
  <div id="cart-empty" class="text-center py-5 d-none">
    <div class="display-6 mb-2">🛒</div>
    <h5 class="mb-2">{{ __('messages.YourCartEmpty') }}</h5>
    <a href="{{ route('store.shop') }}" class="btn btn-primary mt-2">{{ __('messages.GoToShop') }}</a>
  </div>

  <div id="cart-filled" class="d-none">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>{{ __('messages.Product') }}</th>
            <th class="text-end">{{ __('messages.Price') }}</th>
            <th class="text-center store-cart-th-qty">{{ __('messages.Qty') }}</th>
            <th class="text-end">{{ __('messages.Total') }}</th>
            <th class="store-cart-th-actions"></th>
          </tr>
        </thead>
        <tbody id="cart-body"></tbody>
        <tfoot>
          <tr>
            <td colspan="3" class="text-end text-muted">{{ __('messages.Subtotal') }}</td>
            <td class="text-end fw-semibold"><span id="subtotal-val">$0.00</span></td>
            <td></td>
          </tr>
          <tr>
            <td colspan="3" class="text-end h5">{{ __('messages.GrandTotal') }}</td>
            <td class="text-end h5"><span id="grand-val">$0.00</span></td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="d-flex justify-content-between mt-3">
      <a href="{{ route('store.shop') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> {{ __('messages.ContinueShopping') }}
      </a>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-danger" id="btn-clear">{{ __('messages.ClearCart') }}</button>
        <button class="btn btn-primary" id="btn-checkout">{{ __('messages.Checkout') }}</button>
      </div>
    </div>
  </div>
</div>

<script>
window.CartPageData = {
  noimg:       @json(global_asset(upload_path('products') . '/no-image.png')),
  remove:      @json(__('messages.Remove')),
  decrease:    @json(__('messages.Decrease')),
  increase:    @json(__('messages.Increase')),
  variant:     @json(__('messages.Variant')),
  checkoutUrl: @json(route('checkout')),
  loginUrl:    @json(route('store.login.page', [], false)),
};
</script>
<script src="{{ global_asset('store_files/js/cart.js') }}"></script>
@endsection

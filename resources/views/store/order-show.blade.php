{{-- resources/views/store/account/order-show.blade.php --}}
@extends('layouts.store')

@section('content')
@php
  $currency = $s->currency_code ?? '$';
  use App\Models\StoreSetting;

  $s = $s ?? StoreSetting::first();
@endphp

<section class="border-bottom bg-light">
  <div class="container py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
      <div>
        <a href="{{ route('account.orders') }}" class="text-decoration-none">
          <i class="bi bi-arrow-left"></i> {{ __('messages.BackToOrders') }}
        </a>
        <h1 class="h5 mb-0 mt-2">{{ __('messages.OrderDetails') }}</h1>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" id="btnPrint">
          <i class="bi bi-printer"></i> {{ __('messages.Print') }}
        </button>
      </div>
    </div>
  </div>
</section>

<div class="container py-4" id="order-app" data-order-id="{{ $id ?? request()->route('id') }}">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      {{-- Header card --}}
      <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
              <div class="text-muted small">{{ __('messages.Order') }}</div>
              <h3 class="h5 mb-0">
                <span id="o-code">—</span>
              </h3>
              <div class="small text-muted mt-1">
                <span id="o-date">—</span> • <span id="o-time">—</span>
              </div>
            </div>
            <div class="text-end">
              <span id="o-status-badge" class="badge rounded-pill bg-secondary">—</span>
              <div class="small text-muted mt-2">
                <i class="bi bi-shop"></i>
                <span id="o-warehouse">—</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Items + Summary --}}
      <div class="row">
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-0">
              <div class="p-3 border-bottom">
                <h6 class="mb-0">{{ __('messages.Items') }}</h6>
              </div>
              <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>{{ __('messages.Product') }}</th>
                      <th class="text-center store-order-th-qty">{{ __('messages.Qty') }}</th>
                      <th class="text-end store-order-th-price">{{ __('messages.Price') }}</th>
                      <th class="text-end store-order-th-total">{{ __('messages.Total') }}</th>
                    </tr>
                  </thead>
                  <tbody id="o-items">
                    <tr><td colspan="4" class="text-center text-muted py-4">—</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
              <h6 class="mb-3">{{ __('messages.Summary') }}</h6>
              <ul class="list-unstyled mb-0">
                <li class="d-flex justify-content-between small text-muted">
                  <span>{{ __('messages.Subtotal') }}</span>
                  <strong id="o-subtotal">{{ $currency }}0.00</strong>
                </li>
                <li class="d-flex justify-content-between small text-muted mt-2">
                  <span>{{ __('messages.Shipping') }}</span>
                  <strong id="o-shipping">{{ $currency }}0.00</strong>
                </li>
                <li class="d-flex justify-content-between small text-muted mt-2">
                  <span>{{ __('messages.Discount') }}</span>
                  <strong id="o-discount">-{{ $currency }}0.00</strong>
                </li>
                <li class="d-flex justify-content-between h5 mt-3 border-top pt-3">
                  <span>{{ __('messages.Total') }}</span>
                  <strong id="o-total">{{ $currency }}0.00</strong>
                </li>
              </ul>
            </div>
          </div>

          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
              <h6 class="mb-2">{{ __('messages.StatusHelp') }}</h6>
              <ul class="small text-muted mb-0">
                <li><span class="badge bg-warning">pending</span> {{ __('messages.StatusPendingHelp') }}</li>
                <li><span class="badge bg-success">confirmed</span> {{ __('messages.StatusConfirmedHelp') }}</li>
                <li><span class="badge bg-danger">cancelled</span> {{ __('messages.StatusCancelledHelp') }}</li>
              </ul>
            </div>
          </div>

        </div>
      </div>

      {{-- Empty state (hidden by default) --}}
      <div id="o-empty" class="text-center text-muted py-5 d-none">
        <div class="display-6">🧾</div>
        <p class="mt-2">{{ __('messages.OrderNotFound') }}</p>
        <a href="{{ route('account.orders') }}" class="btn btn-outline-primary">{{ __('messages.BackToOrders') }}</a>
      </div>

    </div>
  </div>
</div>

<script>
window.OrderShowData = { currency: '{{ $currency }}' };
</script>
<script src="{{ global_asset('store_files/js/order-show.js') }}"></script>
@endsection

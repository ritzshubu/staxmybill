@extends('layouts.store')

@section('content')
@php
  $currency = $s->currency_code ?? 'USD';
@endphp

<section class="border-bottom bg-gradient-subtle">
  <div class="container py-4 d-flex align-items-center justify-content-between">
    <div>
      <h1 class="h4 mb-1">{{ __('messages.MyOrders') }}</h1>
      <div class="text-muted small">{{ __('messages.TrackOrdersStatus') }}</div>
    </div>
    <a href="{{ url('/online_store/account') }}" class="btn btn-outline-secondary">
      <i class="bi bi-person me-1"></i> {{ __('messages.Account') }}
    </a>
  </div>
</section>

<div class="container py-4" id="orders-app">
  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
      <div class="d-flex flex-wrap gap-2 align-items-end mb-3">
        <div>
          <label class="form-label small mb-1">{{ __('messages.Search') }}</label>
          <input type="text" id="ord-q" class="form-control form-control-sm" placeholder="{{ __('messages.RefOrDate') }}">
        </div>
        <div>
          <label class="form-label small mb-1">{{ __('messages.Status') }}</label>
          <select id="ord-status" class="form-select form-select-sm">
            <option value="">{{ __('messages.All') }}</option>
            <option value="pending">{{ __('messages.pending') }}</option>
            <option value="confirmed">{{ __('messages.confirmed') }}</option>
            <option value="cancelled">{{ __('messages.cancelled') }}</option>
          </select>
        </div>
        <button id="ord-refresh" class="btn btn-sm btn-primary">
          <i class="bi bi-arrow-repeat"></i> {{ __('messages.Update') }}
        </button>
      </div>

      <div id="ord-empty" class="text-center text-muted py-5 d-none">
        <div class="display-6">📦</div>
        <p class="mt-2 mb-4">{{ __('messages.NoOrdersYet') }}</p>
        <a href="{{ route('store.shop') }}" class="btn btn-outline-primary">
          <i class="bi bi-bag"></i> {{ __('messages.GoShopping') }}
        </a>
      </div>

      <div class="table-responsive">
        <table class="table align-middle" id="ord-table">
          <thead>
            <tr>
              <th>{{ __('messages.Ref') }}</th>
              <th>{{ __('messages.Date') }}</th>
              <th class="text-center">{{ __('messages.Status') }}</th>
              <th class="text-end">{{ __('messages.Total') }}</th>
              <th class="text-end">{{ __('messages.Action') }}</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <nav class="mt-3">
        <ul class="pagination pagination-sm mb-0" id="ord-pager"></ul>
      </nav>
    </div>
  </div>
</div>

<script>
window.AccountOrdersData = {
  currency: @json($currency),
  statusLabels: {
    pending:   @json(__('messages.pending')),
    confirmed: @json(__('messages.confirmed')),
    cancelled: @json(__('messages.cancelled')),
  },
  viewUrlBase: @json(url('/online_store/account/orders/')),
  viewLabel:   @json(__('messages.View')),
};
</script>
<script src="{{ global_asset('store_files/js/account-orders.js') }}"></script>
@endsection

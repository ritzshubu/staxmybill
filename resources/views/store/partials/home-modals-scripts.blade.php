@php
  $currency = $currency ?? (isset($s) ? ($s->currency_code ?? '$') : '$');
  $nlBtn    = $nlBtn ?? __('messages.Subscribe');
@endphp
{{-- Quick View Modal --}}
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-lg-6">
            <div class="qv-media">
              <img id="qvImg" src="" alt="Product" class="qv-img">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="p-4">
              <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="{{ __('messages.Close') }}"></button>
              <h3 id="qvTitle" class="h5 mb-1">—</h3>
              <div id="qvPrice" class="h4 text-primary mb-3">—</div>
              <div id="qvDesc" class="text-muted mb-3 store-qv-desc">—</div>
              <div id="qvVariantWrap" class="mb-3 d-none">
                <div class="fw-semibold mb-1">{{ __('messages.ChooseVariant') }}</div>
                <ul id="qvVariantList" class="list-group mb-2"></ul>
                <div class="text-muted small" id="qvSelectedInfo">—</div>
              </div>
              <div class="d-flex gap-2">
                <button type="button" id="qvAddBtn" class="btn btn-primary">
                  <i class="bi bi-cart-plus"></i> {{ __('messages.AddToCart') }}
                </button>
              </div>
              <div id="qvStatus" class="small text-muted mt-3 store-qv-status">—</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Variant Picker Modal --}}
<div class="modal fade" id="variantPickerModal" tabindex="-1" aria-labelledby="variantPickerLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title" id="variantPickerLabel">{{ __('messages.ChooseVariant') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.Close') }}"></button>
      </div>
      <div class="modal-body">
        <div id="vpProductTitle" class="fw-semibold mb-2">—</div>
        <ul id="vpVariantList" class="list-group mb-3"></ul>
        <div class="d-flex align-items-center justify-content-between">
          <div class="text-muted small" id="vpSelectedInfo">—</div>
          <button type="button" class="btn btn-primary" id="vpConfirmBtn" disabled>
            <i class="bi bi-cart-plus"></i> {{ __('messages.AddToCart') }}
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
window.HomeModalsData = {
  noimg:           @json(global_asset(upload_path('products') . '/no-image.png')),
  currency:        @json($currency),
  outOfStockMsg:   @json(__('messages.OutOfStock')),
  selectVariantMsg:@json(__('messages.SelectVariant')),
  newsletterThanks:@json(__('messages.NewsletterThanks')),
  newsletterFailed:@json(__('messages.NewsletterFailed')),
  networkError:    @json(__('messages.NetworkErrorTryAgain')),
  nlBtn:           @json($nlBtn),
  newsletterUrl:   @json(route('newsletter.subscribe')),
};
</script>
<script src="{{ global_asset('store_files/js/home-modals.js') }}"></script>

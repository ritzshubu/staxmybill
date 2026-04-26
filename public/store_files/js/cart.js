(function(){
  var D          = window.CartPageData || {};
  var $empty     = document.getElementById('cart-empty');
  var $filled    = document.getElementById('cart-filled');
  var $body      = document.getElementById('cart-body');
  var $subtotal  = document.getElementById('subtotal-val');
  var $grand     = document.getElementById('grand-val');
  var $btnClear  = document.getElementById('btn-clear');
  var $btnCheckout = document.getElementById('btn-checkout');

  var CURRENCY   = document.querySelector('meta[name="currency"]') ? document.querySelector('meta[name="currency"]').content : '$';
  var NOIMG      = D.noimg || '';
  var T_REMOVE   = D.remove || '';
  var T_DECR     = D.decrease || '';
  var T_INCR     = D.increase || '';
  var T_VARIANT  = D.variant || '';
  var CHECKOUT_URL     = D.checkoutUrl || '/checkout';
  var LOGIN_PAGE_URL   = D.loginUrl || '';
  var HIDE_PRICES = !!window.__HIDE_PRICES__;

  function money(val, currency) {
    var sym = currency || CURRENCY;
    return sym + Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function escapeHtml(s){
    return String(s || '').replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; });
  }

  function variantBadge(it){
    if (it.variant_name && String(it.variant_name).trim()) {
      return '<span class="variant-pill"><i class="bi bi-grid-3x3-gap-fill"></i> ' + escapeHtml(it.variant_name) + '</span>';
    }
    if (it.product_variant_id) {
      return '<span class="variant-pill"><i class="bi bi-grid-3x3-gap-fill"></i> ' + T_VARIANT + ' #' + String(it.product_variant_id) + '</span>';
    }
    if (typeof it.id === 'string' && it.id.includes(':')) {
      var parts = it.id.split(':');
      if (parts[1]) {
        return '<span class="variant-pill"><i class="bi bi-grid-3x3-gap-fill"></i> ' + T_VARIANT + ' #' + parts[1] + '</span>';
      }
    }
    return '';
  }

  function render() {
    var cart = (window.CartLS && window.CartLS.get) ? CartLS.get() : {items:[], currency:CURRENCY, subtotal:0, grand:0};

    if (!cart.items.length) {
      $empty.classList.remove('d-none');
      $filled.classList.add('d-none');
      return;
    }
    $empty.classList.add('d-none');
    $filled.classList.remove('d-none');

    $body.innerHTML = '';
    for (var i = 0; i < cart.items.length; i++) {
      var it = cart.items[i];
      var tr = document.createElement('tr');
      tr.dataset.id = it.id;

      var vBadge   = variantBadge(it);
      var imgSrc   = it.image || NOIMG;
      var safeName = escapeHtml(it.name);
      var allowOverselling = window.__ALLOW_OVERSELLING__ !== false;
      var maxAttr = (!allowOverselling && it.stock != null) ? ' max="' + Math.max(1, Number(it.stock)) + '"' : '';

      tr.innerHTML =
        '<td>' +
          '<div class="d-flex align-items-center gap-3">' +
            '<img src="' + imgSrc + '" alt="' + safeName + '" class="prod-thumb">' +
            '<div>' +
              '<div class="fw-semibold">' + safeName + '</div>' +
              (vBadge ? '<div class="mt-1">' + vBadge + '</div>' : '') +
              '<div class="text-muted small">#' + escapeHtml(String(it.id)) + '</div>' +
            '</div>' +
          '</div>' +
        '</td>' +
        '<td class="text-end">' + (HIDE_PRICES ? '' : money(it.price, it.currency)) + '</td>' +
        '<td class="text-center">' +
          '<div class="input-group input-group-sm justify-content-center">' +
            '<button class="btn btn-outline-secondary js-dec" type="button" aria-label="' + T_DECR + '">−</button>' +
            '<input type="number" class="form-control text-center js-qty store-input-qty-narrow" min="1"' + maxAttr + ' value="' + it.qty + '">' +
            '<button class="btn btn-outline-secondary js-inc" type="button" aria-label="' + T_INCR + '">+</button>' +
          '</div>' +
        '</td>' +
        '<td class="text-end fw-semibold js-line">' + (HIDE_PRICES ? '' : money((Number(it.price)||0) * (Number(it.qty)||0), it.currency)) + '</td>' +
        '<td class="text-end">' +
          '<button class="btn btn-sm btn-outline-danger js-remove" title="' + T_REMOVE + '"><i class="bi bi-trash"></i></button>' +
        '</td>';

      $body.appendChild(tr);
    }

    $subtotal.textContent = HIDE_PRICES ? '—' : money(cart.subtotal, cart.currency);
    $grand.textContent    = HIDE_PRICES ? '—' : money(cart.grand, cart.currency);
  }

  document.addEventListener('click', function(e) {
    var row = e.target.closest('tr[data-id]');
    if (!row) return;

    if (e.target.closest('.js-dec')) {
      var input = row.querySelector('.js-qty');
      input.value = Math.max(1, parseInt(input.value || '1', 10) - 1);
      CartLS.setQty(row.dataset.id, parseInt(input.value, 10));
      render(); return;
    }
    if (e.target.closest('.js-inc')) {
      var input2 = row.querySelector('.js-qty');
      input2.value = Math.max(1, parseInt(input2.value || '1', 10) + 1);
      CartLS.setQty(row.dataset.id, parseInt(input2.value, 10));
      render(); return;
    }
    if (e.target.closest('.js-remove')) {
      CartLS.remove(row.dataset.id);
      render(); return;
    }
  });

  document.addEventListener('change', function(e) {
    var input = e.target.closest('.js-qty');
    if (!input) return;
    var row = input.closest('tr[data-id]');
    var val = Math.max(1, parseInt(input.value || '1', 10));
    input.value = val;
    CartLS.setQty(row.dataset.id, val);
    render();
  });

  if ($btnClear) $btnClear.addEventListener('click', function() {
    CartLS.clear();
    render();
  });

  if ($btnCheckout) $btnCheckout.addEventListener('click', function(e){
    e.preventDefault();
    if (window.__LOGGED_IN__) {
      window.location.href = CHECKOUT_URL;
    } else {
      var modalEl = document.getElementById('authModal');
      if (window.bootstrap && modalEl) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      } else {
        window.location.href = LOGIN_PAGE_URL;
      }
    }
  });

  render();
  window.addEventListener('cart:changed', render);
})();

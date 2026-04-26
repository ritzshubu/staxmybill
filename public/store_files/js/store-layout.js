// Avatar fallback
(function() {
  var avatarImg = document.getElementById('store-avatar-img');
  if (avatarImg) {
    avatarImg.addEventListener('error', function() {
      this.src = this.getAttribute('data-fallback');
    }, { once: true });
  }
})();

// Stock alert toast
window.showStockAlert = function(msg){
  var el = document.getElementById('store-stock-toast');
  if (!el) return;
  el.textContent = msg;
  el.classList.remove('hidden');
  clearTimeout(window.__stockToastT);
  window.__stockToastT = setTimeout(function(){ el.classList.add('hidden'); }, 4000);
};

// Page loader
window.addEventListener("load", function() {
  var loader = document.getElementById("page-loader");
  if (loader) {
    loader.classList.add("hidden");
    setTimeout(function(){ loader.style.display = "none"; }, 300);
  }
});

/* LocalStorage cart */
(function(){
  if (window.CartLS) return;
  var KEY = 'shop.cart.v1';
  var curMeta = document.querySelector('meta[name="currency"]');
  var cur = (curMeta && curMeta.content) ? curMeta.content : '$';

  function load(){
    try { var c = JSON.parse(localStorage.getItem(KEY)||'{}'); if (Array.isArray(c.items)) return calc(c); } catch(e){}
    return calc({items:[], currency: cur});
  }
  function save(c){ localStorage.setItem(KEY, JSON.stringify(c)); window.dispatchEvent(new CustomEvent('cart:changed',{detail:c})); }
  function calc(c){ c.subtotal = c.items.reduce(function(a,i){return a + (Number(i.price)||0)*(Number(i.qty)||0)}, 0);
                    c.grand = c.subtotal; return c; }
  function idx(c,id){ return c.items.findIndex(function(i){return String(i.id)===String(id)}); }

  window.CartLS = {
    get: function(){ return load(); },
    add: function(item, qty){
      qty = qty == null ? 1 : qty;
      var allowOverselling = window.__ALLOW_OVERSELLING__ !== false;
      var c = load(); var i = idx(c, item.id);
      var stock = (item && (typeof item.stock === 'number' || (typeof item.stock !== 'undefined' && item.stock !== null))) ? Number(item.stock) : null;
      var requested = Number(qty) || 1;
      if (i > -1) {
        var existingQty = c.items[i].qty || 0;
        var newQty = existingQty + requested;
        if (!allowOverselling && stock != null) {
          var maxQty = Math.max(0, stock);
          newQty = Math.min(newQty, maxQty);
          if (newQty <= 0) {
            if (window.showStockAlert && window.__MSG_ALREADY_MAX__) window.showStockAlert((window.__MSG_ALREADY_MAX__ + '').replace('%s', maxQty));
            return c;
          }
          if (newQty < existingQty + requested && window.showStockAlert && window.__MSG_MAX_ADDED__) {
            var added = newQty - existingQty;
            window.showStockAlert((window.__MSG_MAX_ADDED__ + '').replace('%s', maxQty).replace('%s', added));
          }
        }
        c.items[i].qty = newQty;
        if (stock != null && c.items[i].stock === undefined) c.items[i].stock = stock;
      } else {
        var addQty = Math.max(1, requested);
        if (!allowOverselling && stock != null) {
          var maxStock = Math.max(1, stock);
          addQty = Math.min(addQty, maxStock);
          if (addQty < requested && window.showStockAlert && window.__MSG_MAX_ADDED__) window.showStockAlert((window.__MSG_MAX_ADDED__ + '').replace('%s', maxStock).replace('%s', addQty));
        }
        var row = { id: String(item.id), name: item.name || '', price: Number(item.price) || 0, qty: addQty, image: item.image || '', slug: item.slug || '', currency: item.currency || c.currency };
        if (stock != null) row.stock = stock;
        c.items.push(row);
      }
      save(calc(c)); window.dispatchEvent(new CustomEvent('cart:add-item')); return c;
    },
    setQty: function(id, q){
      var c = load(); var i = idx(c, id);
      if (i < 0) return c;
      var allowOverselling = window.__ALLOW_OVERSELLING__ !== false;
      var requested = Math.max(1, Number(q) || 1);
      if (!allowOverselling && c.items[i].stock != null) {
        var maxStock = Math.max(0, Number(c.items[i].stock));
        if (requested > maxStock && window.showStockAlert && window.__MSG_ONLY_X_STOCK__) window.showStockAlert((window.__MSG_ONLY_X_STOCK__ + '').replace('%s', maxStock));
        requested = Math.min(requested, maxStock);
      }
      c.items[i].qty = requested;
      save(calc(c));
      return c;
    },
    remove: function(id){ var c=load(); c.items=c.items.filter(function(i){return String(i.id)!==String(id)}); save(calc(c)); return c; },
    clear: function(){ var base=load(); var c={items:[], currency:base.currency, subtotal:0, grand:0}; save(c); return c; }
  };
})();

/* Badge updater + offcanvas renderer */
(function(){
  var NOIMG = window.__STORE_NOIMG__ || '';
  var badge = document.getElementById('cart-badge');
  function money(v, c){ var sym = c || '$'; return sym + Number(v||0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function updateBadge(){
    if(!badge) return;
    var c = CartLS.get();
    var count = c.items.reduce(function(a,i){return a + (i.qty||0)}, 0);
    badge.textContent = count;
  }
  updateBadge();
  window.addEventListener('cart:changed', updateBadge);
  window.addEventListener('cart:add-item', updateBadge);

  var oc = document.getElementById('miniCart');
  var list = document.getElementById('mc-list');
  var empty = document.getElementById('mc-empty');
  var subEl = document.getElementById('mc-subtotal');
  var grandEl = document.getElementById('mc-grand');
  var clearBtn = document.getElementById('mc-clear');
  var checkoutBtn = document.getElementById('mc-checkout');

  function render(){
    var c = CartLS.get();
    if (!c.items.length){
      empty.classList.remove('d-none');
      list.innerHTML = '';
      subEl.textContent = window.__HIDE_PRICES__ ? '—' : money(0,c.currency);
      grandEl.textContent= window.__HIDE_PRICES__ ? '—' : money(0,c.currency);
      return;
    }
    empty.classList.add('d-none');
    list.innerHTML = '';
    var allowOverselling = window.__ALLOW_OVERSELLING__ !== false;
    c.items.forEach(function(it){
      var row = document.createElement('div');
      row.className = 'list-group-item mc-item';
      row.dataset.id = it.id;
      var maxAttr = (!allowOverselling && it.stock != null) ? ' max="'+Math.max(1,Number(it.stock))+'"' : '';
      row.innerHTML = '\
        <div class="d-flex align-items-center gap-3">\
          <img class="mc-thumb" src="'+(it.image || NOIMG)+'" alt="'+(it.name||'')+'">\
          <div class="flex-grow-1">\
            <div class="fw-semibold text-truncate" title="'+(it.name||'')+'">'+(it.name||'')+'</div>\
            <div class="small text-muted">'+(window.__HIDE_PRICES__ ? '' : money(it.price, it.currency))+'</div>\
            <div class="d-flex align-items-center gap-1 mt-1">\
              <button class="btn btn-outline-secondary btn-sm js-dec" type="button">−</button>\
              <input type="number" class="form-control form-control-sm text-center js-qty" value="'+(it.qty||1)+'" min="1"'+maxAttr+' style="width:70px">\
              <button class="btn btn-outline-secondary btn-sm js-inc" type="button">+</button>\
              <div class="ms-auto fw-semibold js-line">'+(window.__HIDE_PRICES__ ? '' : money((it.price||0)*(it.qty||1), it.currency))+'</div>\
              <button class="btn btn-outline-danger btn-sm ms-2 js-remove" type="button"><i class="bi bi-trash"></i></button>\
            </div>\
          </div>\
        </div>';
      list.appendChild(row);
    });
    subEl.textContent  = window.__HIDE_PRICES__ ? '—' : money(c.subtotal, c.currency);
    grandEl.textContent= window.__HIDE_PRICES__ ? '—' : money(c.grand, c.currency);
  }

  if (oc) {
    oc.addEventListener('shown.bs.offcanvas', render);
    window.addEventListener('cart:changed', render);

    list.addEventListener('click', function(e){
      var row = e.target.closest('.mc-item'); if(!row) return;
      var id = row.dataset.id;
      if (e.target.closest('.js-dec')) {
        var inp = row.querySelector('.js-qty');
        inp.value = Math.max(1, parseInt(inp.value||'1',10) - 1);
        CartLS.setQty(id, inp.value); return;
      }
      if (e.target.closest('.js-inc')) {
        var inp2 = row.querySelector('.js-qty');
        inp2.value = Math.max(1, parseInt(inp2.value||'1',10) + 1);
        CartLS.setQty(id, inp2.value); return;
      }
      if (e.target.closest('.js-remove')) {
        CartLS.remove(id); return;
      }
    });

    list.addEventListener('change', function(e){
      var inp = e.target.closest('.js-qty'); if(!inp) return;
      var row = inp.closest('.mc-item');
      CartLS.setQty(row.dataset.id, Math.max(1, parseInt(inp.value||'1',10)));
    });

    if (clearBtn) clearBtn.addEventListener('click', function(){ CartLS.clear(); });

    var CHECKOUT_URL = window.__CHECKOUT_URL__ || '/checkout';
    if (checkoutBtn) checkoutBtn.addEventListener('click', function(e){
      e.preventDefault();
      if (window.__LOGGED_IN__) { window.location.href = CHECKOUT_URL; return; }
      var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('authModal'));
      modal.show();
    });
  }
})();

/* Global wireup for .js-add-to-cart buttons */
if (!window.__CART_WIREUP__) {
  window.__CART_WIREUP__ = true;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-add-to-cart');
    if (!btn) return;
    if (btn.disabled || btn.getAttribute('data-out-of-stock') === '1') return;

    if (btn.dataset.lock === '1') return;
    btn.dataset.lock = '1';
    setTimeout(function(){ btn.dataset.lock = ''; }, 400);

    var card = btn.closest('.product-card');
    var status = card ? card.querySelector('.js-add-status') : null;

    var curMeta = document.querySelector('meta[name="currency"]');
    var currency = (curMeta && curMeta.content) ? curMeta.content : '$';

    var stockVal = (btn.dataset.stock !== undefined && btn.dataset.stock !== '') ? parseInt(btn.dataset.stock, 10) : undefined;
    var item = {
      id: btn.dataset.id,
      name: btn.dataset.name || (card && card.querySelector('.product-title') ? card.querySelector('.product-title').textContent.trim() : ''),
      price: parseFloat(btn.dataset.price || '0'),
      image: btn.dataset.image || (card && card.querySelector('img') ? card.querySelector('img').src : ''),
      slug: btn.dataset.slug || '',
      currency: btn.dataset.currency || currency,
    };
    if (stockVal !== undefined && !isNaN(stockVal)) item.stock = stockVal;

    var qty = parseInt(btn.dataset.qty || '1', 10) || 1;
    CartLS.add(item, qty);

    var original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>' + (window.__MSG_ADDED__ || 'Added');
    if (status) status.textContent = window.__MSG_ADDED_TO_CART__ || 'Added to cart';
    setTimeout(function () {
      btn.disabled = false;
      btn.innerHTML = original;
      if (status) status.textContent = '';
    }, 800);
  });
}

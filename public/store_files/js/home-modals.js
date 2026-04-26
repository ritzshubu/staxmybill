(function(){
  var D = window.HomeModalsData || {};
  var NOIMG = D.noimg || '';
  var CURRENCY = D.currency || '$';
  var OUT_OF_STOCK_MSG = D.outOfStockMsg || '';
  var SELECT_VARIANT_MSG = D.selectVariantMsg || '';
  var NEWSLETTER_THANKS = D.newsletterThanks || '';
  var NEWSLETTER_FAILED = D.newsletterFailed || '';
  var NETWORK_ERROR = D.networkError || '';
  var NL_BTN = D.nlBtn || '';
  var NEWSLETTER_URL = D.newsletterUrl || '';

  var ALLOW_OVERSELLING = window.__ALLOW_OVERSELLING__ !== false;
  var HIDE_PRICES = !!window.__HIDE_PRICES__;

  function safeParse(str){ try { return JSON.parse(str || '[]'); } catch(e){ return []; } }
  function formatPrice(amount, currency) {
    var sym = currency || CURRENCY;
    var num = Number(amount || 0);
    var formatted = num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    return sym + formatted;
  }
  function money(v, currency){ return formatPrice(v, currency); }
  function html(s){ return String(s||'').replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; }); }

  var qvModalEl = document.getElementById('quickViewModal');
  var imgEl     = document.getElementById('qvImg');
  var titleEl   = document.getElementById('qvTitle');
  var priceEl   = document.getElementById('qvPrice');
  var descEl    = document.getElementById('qvDesc');
  var wrapEl    = document.getElementById('qvVariantWrap');
  var listEl    = document.getElementById('qvVariantList');
  var infoEl    = document.getElementById('qvSelectedInfo');
  var addBtn    = document.getElementById('qvAddBtn');
  var statusEl  = document.getElementById('qvStatus');
  var qvProduct = null, qvSelected = null;
  var zoom = 1, maxZoom = 2.2;

  document.addEventListener('click', function(e){
    var trigger = e.target.closest('.js-quick-view');
    if(!trigger) return;
    e.preventDefault();
    var variants = safeParse(trigger.dataset.variants);
    var simpleStock = (trigger.dataset.stock !== undefined && trigger.dataset.stock !== '') ? parseInt(trigger.dataset.stock, 10) : null;
    qvProduct = {
      id:          Number(trigger.dataset.id),
      slug:        trigger.dataset.slug,
      name:        trigger.dataset.name || '',
      price:       parseFloat(trigger.dataset.price || '0'),
      image:       trigger.dataset.image || NOIMG,
      currency:    trigger.dataset.currency || CURRENCY,
      description: trigger.dataset.description || '',
      variants:    Array.isArray(variants) ? variants : [],
      stock:       simpleStock
    };
    imgEl.src = qvProduct.image || NOIMG;
    titleEl.textContent = qvProduct.name || '—';
    descEl.innerHTML = (qvProduct.description || '').split('\n').map(html).join('<br>');
    listEl.innerHTML = '';
    qvSelected = null;
    if ((qvProduct.variants || []).length){
      wrapEl.classList.remove('d-none');
      (qvProduct.variants || []).forEach(function(v){
        var priceShow = (typeof v.display_price !== 'undefined') ? v.display_price : v.price;
        var vStock = (typeof v.stock !== 'undefined' && v.stock !== null) ? Number(v.stock) : null;
        var outOfStock = !ALLOW_OVERSELLING && vStock !== null && vStock <= 0;
        var stockLabel = outOfStock ? ' <span class="text-danger small">— ' + html(OUT_OF_STOCK_MSG) + '</span>' : '';
        var li = document.createElement('li');
        li.className = 'list-group-item d-flex align-items-center justify-content-between' + (outOfStock ? ' opacity-75' : '');
        li.innerHTML = '<div><div class="fw-semibold">'+html(v.name || '')+stockLabel+'</div><div class="text-muted small">'+(HIDE_PRICES ? '' : money(priceShow, qvProduct.currency))+'</div></div><div><input class="form-check-input" type="radio" name="qvChoice" value="'+v.id+'"></div>';
        listEl.appendChild(li);
      });
      infoEl.textContent = SELECT_VARIANT_MSG;
      addBtn.disabled = true || HIDE_PRICES;
      listEl.addEventListener('change', onQVChange, { once:true });
      priceEl.textContent = HIDE_PRICES ? '' : money(qvProduct.price, qvProduct.currency);
    } else {
      wrapEl.classList.add('d-none');
      infoEl.textContent = '—';
      var simpleOut = !ALLOW_OVERSELLING && qvProduct.stock != null && Number(qvProduct.stock) <= 0;
      addBtn.disabled = simpleOut || HIDE_PRICES;
      if (simpleOut) statusEl.textContent = OUT_OF_STOCK_MSG; else statusEl.textContent = '';
      priceEl.textContent = HIDE_PRICES ? '' : money(qvProduct.price, qvProduct.currency);
    }
    statusEl.textContent = '';
    if (window.bootstrap && qvModalEl) bootstrap.Modal.getOrCreateInstance(qvModalEl).show();
  });

  function onQVChange(){
    var chosen = listEl.querySelector('input[name="qvChoice"]:checked');
    if (!chosen){
      qvSelected = null;
      infoEl.textContent = SELECT_VARIANT_MSG;
      addBtn.disabled = true;
      statusEl.textContent = '';
    } else {
      var id = Number(chosen.value);
      qvSelected = (qvProduct.variants || []).find(function(v){ return Number(v.id) === id; }) || null;
      if (qvSelected){
        var priceShow = (typeof qvSelected.display_price !== 'undefined') ? qvSelected.display_price : qvSelected.price;
        var vStock = (typeof qvSelected.stock !== 'undefined' && qvSelected.stock !== null) ? Number(qvSelected.stock) : null;
        var outOfStock = !ALLOW_OVERSELLING && vStock !== null && vStock <= 0;
        infoEl.textContent = (qvSelected.name || '') + (HIDE_PRICES ? '' : ' — ' + money(priceShow, qvProduct.currency)) + (outOfStock ? ' (' + OUT_OF_STOCK_MSG + ')' : '');
        priceEl.textContent = HIDE_PRICES ? '' : money(priceShow, qvProduct.currency);
        addBtn.disabled = outOfStock || HIDE_PRICES;
        statusEl.textContent = outOfStock ? OUT_OF_STOCK_MSG : '';
      }
    }
    listEl.addEventListener('change', onQVChange, { once:true });
  }

  addBtn.addEventListener('click', function(){
    if (!qvProduct || addBtn.disabled) return;
    if (!ALLOW_OVERSELLING && (qvProduct.variants || []).length && qvSelected && (qvSelected.stock == null ? false : Number(qvSelected.stock) <= 0)) return;
    if (!ALLOW_OVERSELLING && !(qvProduct.variants || []).length && qvProduct.stock != null && Number(qvProduct.stock) <= 0) return;
    var item;
    if ((qvProduct.variants || []).length){
      if (!qvSelected) { statusEl.textContent = SELECT_VARIANT_MSG; return; }
      var priceUse = (typeof qvSelected.display_price !== 'undefined') ? qvSelected.display_price : qvSelected.price;
      var stock = (typeof qvSelected.stock !== 'undefined' && qvSelected.stock !== null) ? Number(qvSelected.stock) : null;
      item = { id: String(qvProduct.id) + ':' + String(qvSelected.id), product_id: qvProduct.id, product_variant_id: Number(qvSelected.id), name: (qvProduct.name || 'Item') + ' — ' + (qvSelected.name || ''), variant_name: qvSelected.name || '', price: Number(priceUse || 0), qty: 1, image: qvProduct.image || NOIMG, slug: qvProduct.slug || '', currency: qvProduct.currency || CURRENCY, stock: stock };
    } else {
      item = { id: String(qvProduct.id), product_id: qvProduct.id, name: qvProduct.name || 'Item', price: Number(qvProduct.price || 0), qty: 1, image: qvProduct.image || NOIMG, slug: qvProduct.slug || '', currency: qvProduct.currency || CURRENCY, stock: qvProduct.stock != null ? Number(qvProduct.stock) : null };
    }
    try { CartLS.add(item, 1); } catch(e){ console.error(e); }
    if (window.bootstrap && qvModalEl) bootstrap.Modal.getOrCreateInstance(qvModalEl).hide();
  });

  imgEl.addEventListener('click', function(){ zoom = (zoom === 1 ? maxZoom : 1); imgEl.style.transform = 'scale(' + zoom + ')'; imgEl.style.cursor = (zoom > 1 ? 'zoom-out' : 'zoom-in'); });
  imgEl.addEventListener('mousemove', function(e){ if(zoom === 1) return; var rect = imgEl.getBoundingClientRect(); var x = ((e.clientX - rect.left) / rect.width) * 100; var y = ((e.clientY - rect.top) / rect.height) * 100; imgEl.style.transformOrigin = x + '% ' + y + '%'; });
  qvModalEl.addEventListener('hidden.bs.modal', function(){ zoom = 1; imgEl.style.transform = 'scale(1)'; imgEl.style.transformOrigin = 'center center'; });

  /* ---------- VARIANT PICKER ---------- */
  var vpEl    = document.getElementById('variantPickerModal');
  var vpTitle = document.getElementById('vpProductTitle');
  var vpList  = document.getElementById('vpVariantList');
  var vpInfo  = document.getElementById('vpSelectedInfo');
  var vpBtn   = document.getElementById('vpConfirmBtn');
  var vpProduct = null, vpSelected = null;

  function openVariantPicker(source){
    var variants = safeParse(source.dataset.variants);
    vpProduct = {
      id:       Number(source.dataset.productId || source.dataset.id),
      name:     source.dataset.name || source.getAttribute('data-name') || '',
      image:    source.dataset.productImage || source.dataset.image || NOIMG,
      currency: source.dataset.currency || CURRENCY,
      slug:     source.dataset.slug || '',
      variants: Array.isArray(variants) ? variants : []
    };
    vpSelected = null;
    vpTitle.textContent = vpProduct.name || '';
    vpList.innerHTML = '';
    (vpProduct.variants || []).forEach(function(v){
      var priceShow = (typeof v.display_price !== 'undefined') ? v.display_price : v.price;
      var vStock = (typeof v.stock !== 'undefined' && v.stock !== null) ? Number(v.stock) : null;
      var outOfStock = !ALLOW_OVERSELLING && vStock !== null && vStock <= 0;
      var stockLabel = outOfStock ? ' <span class="text-danger small">— ' + html(OUT_OF_STOCK_MSG) + '</span>' : '';
      var li = document.createElement('li');
      li.className = 'list-group-item d-flex align-items-center justify-content-between' + (outOfStock ? ' opacity-75' : '');
      li.innerHTML = '<div><div class="fw-semibold">'+html(v.name || '')+stockLabel+'</div><div class="text-muted small">'+(HIDE_PRICES ? '' : money(priceShow, vpProduct.currency))+'</div></div><div><input class="form-check-input" type="radio" name="vpChoice" value="'+v.id+'"></div>';
      vpList.appendChild(li);
    });
    vpInfo.textContent = SELECT_VARIANT_MSG;
    vpBtn.disabled = true || HIDE_PRICES;
    vpList.addEventListener('change', onVPChange, { once:true, passive:false });
    if (window.bootstrap && vpEl) bootstrap.Modal.getOrCreateInstance(vpEl).show();
  }

  function onVPChange(){
    var chosen = vpList.querySelector('input[name="vpChoice"]:checked');
    if (!chosen){ vpSelected = null; vpBtn.disabled = true; vpInfo.textContent = SELECT_VARIANT_MSG; }
    else {
      var id = Number(chosen.value);
      vpSelected = (vpProduct.variants || []).find(function(v){ return Number(v.id) === id; }) || null;
      if (vpSelected){
        var priceShow = (typeof vpSelected.display_price !== 'undefined') ? vpSelected.display_price : vpSelected.price;
        var vStock = (typeof vpSelected.stock !== 'undefined' && vpSelected.stock !== null) ? Number(vpSelected.stock) : null;
        var outOfStock = !ALLOW_OVERSELLING && vStock !== null && vStock <= 0;
        vpInfo.textContent = (vpSelected.name || '') + (HIDE_PRICES ? '' : ' — ' + money(priceShow, vpProduct.currency)) + (outOfStock ? ' (' + OUT_OF_STOCK_MSG + ')' : '');
        vpBtn.disabled = outOfStock || HIDE_PRICES;
      }
    }
    vpList.addEventListener('change', onVPChange, { once:true, passive:false });
  }

  vpBtn.addEventListener('click', function(){
    if (!vpProduct || !vpSelected || vpBtn.disabled) return;
    if (!ALLOW_OVERSELLING && vpSelected.stock != null && Number(vpSelected.stock) <= 0) return;
    var priceUse = (typeof vpSelected.display_price !== 'undefined') ? vpSelected.display_price : vpSelected.price;
    var stock = (typeof vpSelected.stock !== 'undefined' && vpSelected.stock !== null) ? Number(vpSelected.stock) : null;
    var item = { id: String(vpProduct.id) + ':' + String(vpSelected.id), product_id: vpProduct.id, product_variant_id: Number(vpSelected.id), name: (vpProduct.name || 'Item') + ' — ' + (vpSelected.name || ''), variant_name: vpSelected.name || '', price: Number(priceUse || 0), qty: 1, image: vpProduct.image || NOIMG, slug: vpProduct.slug || '', currency: vpProduct.currency || CURRENCY, stock: stock };
    try { CartLS.add(item, 1); } catch(e){ console.error(e); }
    if (window.bootstrap && vpEl) bootstrap.Modal.getOrCreateInstance(vpEl).hide();
  });

  document.addEventListener('click', function(e){
    var btn = e.target.closest('.js-add-to-cart');
    if (!btn) return;
    var variants = safeParse(btn.dataset.variants);
    if (Array.isArray(variants) && variants.length){
      e.preventDefault(); e.stopPropagation(); e.stopImmediatePropagation();
      if (!btn.dataset.productId) btn.dataset.productId = btn.dataset.id || '';
      if (!btn.dataset.productImage) btn.dataset.productImage = btn.dataset.image || NOIMG;
      openVariantPicker(btn);
      return;
    }
  }, true);

  /* ---------- NEWSLETTER ---------- */
  document.addEventListener('DOMContentLoaded', function(){
    var form       = document.getElementById('newsletterForm');
    var emailInput = document.getElementById('newsletterEmail');
    var btn        = document.getElementById('newsletterBtn');
    var msg        = document.getElementById('newsletterMsg');
    if (!form) return;
    form.addEventListener('submit', function(e){
      e.preventDefault();
      msg.textContent = '';
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
      var tokenInput = document.querySelector('input[name="_token"]');
      fetch(NEWSLETTER_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': tokenInput ? tokenInput.value : '', 'Accept': 'application/json' },
        body: new FormData(form)
      })
      .then(function(resp){
        return resp.json().catch(function(){ return {}; }).then(function(data){ return { ok: resp.ok, data: data }; });
      })
      .then(function(r){
        if (r.ok) { msg.className = 'text-success small mt-2'; msg.textContent = NEWSLETTER_THANKS; emailInput.value = ''; }
        else { msg.className = 'text-danger small mt-2'; msg.textContent = r.data.message || NEWSLETTER_FAILED; }
      })
      .catch(function(){ msg.className = 'text-danger small mt-2'; msg.textContent = NETWORK_ERROR; })
      .finally(function(){ btn.disabled = false; btn.innerHTML = '<i class="bi bi-envelope-paper me-1"></i> ' + NL_BTN; });
    });
  });
})();

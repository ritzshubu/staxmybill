(function(){
  var D        = window.ThankYouData || {};
  var CURRENCY = document.querySelector('meta[name="currency"]') ? document.querySelector('meta[name="currency"]').content : (D.currency || '$');
  var NOIMG    = D.noimg || '';
  var QTY_LABEL = D.qtyLabel || 'Qty';

  function fmt(v){ return CURRENCY + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  var empty   = document.getElementById('ty-empty');
  var wrap    = document.getElementById('ty-receipt');
  var noEl    = document.getElementById('ty-no');
  var dateEl  = document.getElementById('ty-date');
  var listEl  = document.getElementById('ty-list');
  var subEl   = document.getElementById('ty-subtotal');
  var grandEl = document.getElementById('ty-grand');
  var printBtn= document.getElementById('ty-print');

  var rec = null;
  try { rec = JSON.parse(localStorage.getItem('shop.last_order') || 'null'); } catch(e){ rec = null; }

  if (!rec || !Array.isArray(rec.items) || !rec.items.length){
    empty.classList.remove('d-none');
    return;
  }

  wrap.classList.remove('d-none');
  noEl.textContent = '#' + (rec.order_no || '—');

  var dt = new Date(rec.placed_at || Date.now());
  var htmlLang = document.documentElement.getAttribute('lang') || undefined;
  dateEl.textContent = htmlLang ? dt.toLocaleString(htmlLang) : dt.toLocaleString();

  listEl.innerHTML = '';
  rec.items.forEach(function(it){
    var name = String(it.name || '');
    var line = document.createElement('div');
    line.className = 'ty-line';
    line.innerHTML =
      '<img class="ty-thumb" src="' + (it.image || NOIMG) + '" alt="' + name.replace(/"/g,'&quot;') + '">' +
      '<div class="flex-grow-1">' +
        '<div class="fw-semibold text-truncate" title="' + name.replace(/"/g,'&quot;') + '">' + name + '</div>' +
        '<div class="small text-muted">' + QTY_LABEL + ': ' + Number(it.qty||0) + '</div>' +
      '</div>' +
      '<div class="fw-semibold">' + fmt((Number(it.price)||0) * (Number(it.qty)||0)) + '</div>';
    listEl.appendChild(line);
  });

  var subtotal = Number(rec.totals ? rec.totals.subtotal : 0) || 0;
  subEl.textContent   = fmt(subtotal);
  grandEl.textContent = fmt(Number(rec.totals ? (rec.totals.grand !== undefined ? rec.totals.grand : subtotal) : subtotal));

  if (printBtn) printBtn.addEventListener('click', function(){ window.print(); });
})();

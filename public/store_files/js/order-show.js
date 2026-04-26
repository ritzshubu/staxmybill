(function(){
  var wrap  = document.getElementById('order-app');
  var id    = wrap ? wrap.dataset.orderId : null;
  var cur   = document.querySelector('meta[name="currency"]') ? document.querySelector('meta[name="currency"]').content : (window.OrderShowData ? window.OrderShowData.currency : '$');

  var el = {
    code:     document.getElementById('o-code'),
    date:     document.getElementById('o-date'),
    time:     document.getElementById('o-time'),
    badge:    document.getElementById('o-status-badge'),
    wh:       document.getElementById('o-warehouse'),
    items:    document.getElementById('o-items'),
    subtotal: document.getElementById('o-subtotal'),
    shipping: document.getElementById('o-shipping'),
    discount: document.getElementById('o-discount'),
    total:    document.getElementById('o-total'),
    empty:    document.getElementById('o-empty'),
  };

  function money(n){ return cur + Number(n||0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
  function badgeClass(status){
    status = String(status||'').toLowerCase();
    return status === 'pending'   ? 'badge pending'
         : status === 'confirmed' ? 'badge confirmed'
         : status === 'cancelled' ? 'badge cancelled'
         : 'badge bg-secondary';
  }
  function escapeHtml(s){
    return String(s||'').replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; });
  }

  function load(){
    if (!id) return showEmpty();
    fetch('/online_store/my/orders/' + id, { headers:{'Accept':'application/json'} })
      .then(function(res){
        if (!res.ok) throw new Error('not ok');
        return res.json();
      })
      .then(function(o){
        el.code.textContent = o.code || ('#'+o.id);
        el.date.textContent = o.date || '—';
        el.time.textContent = o.time || '—';
        el.wh.textContent   = o.warehouse_name || '—';

        el.badge.className  = badgeClass(o.status);
        el.badge.textContent= o.status || '—';

        el.items.innerHTML = '';
        if (Array.isArray(o.items) && o.items.length){
          o.items.forEach(function(it){
            var tr = document.createElement('tr');
            tr.innerHTML =
              '<td>' + escapeHtml(it.name||('#'+it.product_id)) + '</td>' +
              '<td class="text-center">' + Number(it.qty||0) + '</td>' +
              '<td class="text-end">' + money(it.price) + '</td>' +
              '<td class="text-end">' + money((it.price||0)*(it.qty||0)) + '</td>';
            el.items.appendChild(tr);
          });
        } else {
          el.items.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">—</td></tr>';
        }

        el.subtotal.textContent = money(o.subtotal);
        el.shipping.textContent = money(o.shipping||0);
        el.discount.textContent = '-' + money(o.discount||0);
        el.total.textContent    = money(o.total);
      })
      .catch(function(){ showEmpty(); });
  }

  function showEmpty(){
    if (el.empty) el.empty.classList.remove('d-none');
  }

  var btnPrint = document.getElementById('btnPrint');
  if (btnPrint) btnPrint.addEventListener('click', function(){ window.print(); });

  load();
})();

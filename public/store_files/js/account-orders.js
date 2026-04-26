(function(){
  var D        = window.AccountOrdersData || {};
  var CURRENCY = document.querySelector('meta[name="currency"]') ? document.querySelector('meta[name="currency"]').content : (D.currency || '$');
  var tableBody = document.querySelector('#ord-table tbody');
  var pager     = document.getElementById('ord-pager');
  var emptyBox  = document.getElementById('ord-empty');
  var qInp      = document.getElementById('ord-q');
  var stSel     = document.getElementById('ord-status');
  var btnRef    = document.getElementById('ord-refresh');

  var STATUS_LABELS = D.statusLabels || {};
  var VIEW_URL_BASE = D.viewUrlBase || '';
  var VIEW_LABEL    = D.viewLabel || 'View';

  function money(n){
    try {
      return new Intl.NumberFormat(undefined, { style: 'currency', currency: CURRENCY })
        .format(Number(n || 0));
    } catch(e){
      return (CURRENCY || '$') + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
  }

  function fetchOrders(page){
    page = page || 1;
    var params = new URLSearchParams({
      page: page,
      q: (qInp.value || '').trim(),
      status: stSel.value || '',
      mine: '1'
    });

    var urls = [
      '/online_store/my/orders?' + params.toString(),
      '/online_store/orders?' + params.toString()
    ];

    function tryNext(i){
      if (i >= urls.length) return Promise.resolve({ rows: [], total: 0, page: 1, pages: 1 });
      return fetch(urls[i], { headers: { 'Accept': 'application/json' } })
        .then(function(r){
          if (!r.ok) return tryNext(i + 1);
          return r.json().then(function(data){ return normalize(data); });
        })
        .catch(function(){ return tryNext(i + 1); });
    }

    return tryNext(0);
  }

  function normalize(resp){
    var rows = Array.isArray(resp) ? resp : (resp.data || resp.rows || []);
    var meta = resp.meta || {};
    return {
      rows:  rows,
      total: meta.total !== undefined ? meta.total : rows.length,
      page:  meta.page  !== undefined ? meta.page  : 1,
      pages: meta.pages !== undefined ? meta.pages : 1
    };
  }

  function rowHtml(o){
    var code   = o.code || o.ref || ('#' + o.id);
    var date   = o.date || o.created_at || '';
    var total  = money(o.total || 0);
    var status = String(o.status || '').toLowerCase();

    var badgeClass =
      status === 'confirmed' ? 'success' :
      status === 'pending'   ? 'warning' :
      status === 'cancelled' ? 'danger'  : 'secondary';

    var statusLabel = STATUS_LABELS[status] || status || '—';
    var viewUrl = VIEW_URL_BASE + '/' + o.id;

    return '<tr>' +
      '<td class="fw-semibold">' + code + '</td>' +
      '<td>' + date + '</td>' +
      '<td class="text-center"><span class="badge text-bg-' + badgeClass + ' text-uppercase">' + statusLabel + '</span></td>' +
      '<td class="text-end">' + total + '</td>' +
      '<td class="text-end">' +
        '<a class="btn btn-sm btn-outline-primary" href="' + viewUrl + '">' +
          '<i class="bi bi-eye"></i> ' + VIEW_LABEL +
        '</a>' +
      '</td>' +
    '</tr>';
  }

  function renderPager(page, pages){
    pager.innerHTML = '';
    if (pages <= 1) return;

    function make(p, label, active, disabled){
      var li = document.createElement('li');
      li.className = 'page-item' + (active ? ' active' : '') + (disabled ? ' disabled' : '');
      var a = document.createElement('a');
      a.className = 'page-link';
      a.href = '#';
      a.textContent = label;
      a.addEventListener('click', function(e){ e.preventDefault(); if (!disabled) load(p); });
      li.appendChild(a);
      pager.appendChild(li);
    }

    make(Math.max(1, page - 1), '«', false, page === 1);
    for (var i = 1; i <= pages; i++) make(i, String(i), i === page, false);
    make(Math.min(pages, page + 1), '»', false, page === pages);
  }

  function load(page){
    fetchOrders(page || 1).then(function(res){
      if (!res.rows.length){
        emptyBox.classList.remove('d-none');
        tableBody.innerHTML = '';
        pager.innerHTML = '';
        return;
      }
      emptyBox.classList.add('d-none');
      tableBody.innerHTML = res.rows.map(rowHtml).join('');
      renderPager(res.page, res.pages);
    });
  }

  btnRef.addEventListener('click', function(){ load(1); });
  qInp.addEventListener('keydown', function(e){ if (e.key === 'Enter') load(1); });
  stSel.addEventListener('change', function(){ load(1); });

  load(1);
})();

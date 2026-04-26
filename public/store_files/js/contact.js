document.addEventListener('DOMContentLoaded', function () {
  var D    = window.ContactData || {};
  var form = document.getElementById('contactForm');
  var btn  = document.getElementById('contactSubmit');
  var box  = document.getElementById('contactAlert');

  function clearValidation() {
    var invalids = form.querySelectorAll('.is-invalid');
    for (var i = 0; i < invalids.length; i++) invalids[i].classList.remove('is-invalid');
    var dyn = form.querySelectorAll('.invalid-feedback.js-dyn');
    for (var j = 0; j < dyn.length; j++) dyn[j].parentNode.removeChild(dyn[j]);
  }

  function showAlert(type, html) {
    box.className = 'alert mt-2 alert-' + type;
    box.innerHTML = html;
    box.classList.remove('d-none');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearValidation();
    box.classList.add('d-none');

    var originalBtnHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + (D.sending || '');

    var fd = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
      },
      body: fd
    })
    .then(function (resp) {
      var ct = (resp.headers.get('content-type') || '').toLowerCase();
      if (ct.indexOf('application/json') !== -1) {
        return resp.json().then(function (json) { return { ok: resp.ok, status: resp.status, data: json }; });
      }
      return resp.text().then(function (text) { return { ok: resp.ok, status: resp.status, data: { message: text } }; });
    })
    .then(function (res) {
      if (res.ok) {
        showAlert('success', (res.data && res.data.message) ? res.data.message : (D.contactSuccess || ''));
        form.reset();
        return;
      }

      if (res.status === 422 && res.data && res.data.errors) {
        var errors = res.data.errors || {};
        var listHtml = '<strong>' + (D.fixFollowing || '') + '</strong><ul class="mb-0">';
        for (var field in errors) {
          if (!errors.hasOwnProperty(field)) continue;
          var msgs = errors[field];
          for (var k = 0; k < msgs.length; k++) listHtml += '<li>' + msgs[k] + '</li>';
          var input = form.querySelector('[name="' + field + '"]');
          if (input) {
            input.classList.add('is-invalid');
            var div = document.createElement('div');
            div.className = 'invalid-feedback js-dyn';
            div.textContent = msgs[0];
            if (input.parentNode) input.parentNode.appendChild(div);
          }
        }
        listHtml += '</ul>';
        showAlert('danger', listHtml);
        return;
      }

      var msg = (res.data && (res.data.message || res.data.error)) || (D.somethingWentWrong || '');
      showAlert('danger', msg);
    })
    .catch(function () {
      showAlert('danger', D.networkError || '');
    })
    .finally(function () {
      btn.disabled = false;
      btn.innerHTML = originalBtnHtml;
    });
  });
});

document.getElementById('toggleRegPass').addEventListener('click', function() {
  var el = document.getElementById('regPass');
  if (!el) return;
  var isText = el.type === 'text';
  el.type = isText ? 'password' : 'text';
  this.innerHTML = isText ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
});

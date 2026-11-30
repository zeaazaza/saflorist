/* Ringkasan live form custom + util kecil */
(function () {
  var f = document.getElementById('custom-form');
  if (f) {
    var out = document.getElementById('summary-list');
    var est = document.getElementById('summary-est');
    var rp = function (n) { return 'Rp' + Number(n).toLocaleString('id-ID'); };
    var labels = { flower_type: 'Jenis bunga', color: 'Warna', size: 'Ukuran', paper: 'Kertas', paper_color: 'Warna kertas', ribbon: 'Pita' };
    var update = function () {
      var rows = [], total = parseInt(f.dataset.base || '0', 10);
      Object.keys(labels).forEach(function (k) {
        var el = f.querySelector('input[name="' + k + '"]:checked');
        if (el) { rows.push([labels[k], el.value]); total += parseInt(el.dataset.extra || '0', 10); }
      });
      var ex = [];
      f.querySelectorAll('input[name="extras[]"]:checked').forEach(function (el) { ex.push(el.value); total += parseInt(el.dataset.extra || '0', 10); });
      if (ex.length) rows.push(['Tambahan', ex.join(', ')]);
      out.innerHTML = rows.length ? rows.map(function (r) {
        return '<div class="d-flex justify-content-between gap-3 py-1 border-bottom"><span class="text-muted">' + r[0] + '</span><strong class="text-end">' + r[1].replace(/</g, '&lt;') + '</strong></div>';
      }).join('') : '<p class="text-muted mb-0">Pilihan Anda akan muncul di sini.</p>';
      est.textContent = rp(total);
    };
    f.addEventListener('change', update);
    update();
  }

  var fl = document.querySelectorAll('input[name="fulfillment"]');
  var addr = document.getElementById('address-box');
  if (fl.length && addr) {
    var t = function () {
      var v = document.querySelector('input[name="fulfillment"]:checked');
      addr.classList.toggle('d-none', !v || v.value !== 'antar');
    };
    fl.forEach(function (r) { r.addEventListener('change', t); });
    t();
  }

  // baris item pesanan manual
  var add = document.getElementById('add-row');
  if (add) {
    add.addEventListener('click', function () {
      var tpl = document.querySelector('.item-row');
      var c = tpl.cloneNode(true);
      c.querySelectorAll('input').forEach(function (i) { i.value = i.name.indexOf('qty') > -1 ? 1 : ''; });
      tpl.parentNode.appendChild(c);
    });
  }
})();

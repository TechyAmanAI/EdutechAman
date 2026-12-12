/* Admin: "are you sure" questions and uploading large files in pieces. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) { var b = e.target.closest('[data-ask]'); if (b && !confirm(b.dataset.ask)) e.preventDefault(); });
  var f = document.querySelector('form[data-upload]'); if (!f) return;
  f.addEventListener('submit', async function (e) {
    e.preventDefault();
    var file = f.file.files[0], say = f.querySelector('.formmsg'), bar = f.querySelector('progress'), btn = f.querySelector('button'), size = 4 * 1024 * 1024, n = Math.max(1, Math.ceil(file.size / size));
    var id = Array.from(crypto.getRandomValues(new Uint8Array(16))).map(function (x) { return ('0' + x.toString(16)).slice(-2); }).join('');
    btn.disabled = true; bar.hidden = false; say.textContent = '';
    window.onbeforeunload = function () { return true; };
    try {
      for (var i = 0; i < n; i++) {
        var ok = false, last = '';
        for (var t = 0; t < 3 && !ok; t++) {
          var d = new FormData(), at = i * size;
          Object.entries({ csrf: f.csrf.value, product: f.dataset.product, upload: id, i: i, n: n, at: at, size: file.size, filename: file.name, label: f.label.value, version: f.version.value, replace: f.replace.checked ? '1' : '0' }).forEach(function (x) { d.append(x[0], x[1]); });
          d.append('chunk', file.slice(at, at + size), 'chunk');
          var r = await fetch(f.dataset.upload, { method: 'POST', body: d }).then(function (x) { return x.json(); }).catch(function () { return { error: 'The connection dropped. Try again.' }; });
          ok = !!r.ok; last = r.error; if (!ok && t < 2) await new Promise(function (z) { setTimeout(z, 1500); });
        }
        if (!ok) throw new Error(last);
        bar.value = (i + 1) / n;
      }
      window.onbeforeunload = null; location.reload();
    } catch (x) { window.onbeforeunload = null; btn.disabled = false; say.textContent = x.message; }
  });
})();

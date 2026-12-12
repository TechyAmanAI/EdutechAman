/* Forms, checkout and small page behaviour for the store. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var base = window.STORE.base;
  function send(path, data) {
    return fetch(base + '/api/' + path, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json().catch(function () { return { error: 'Something went wrong. Please try again.' }; }); })
      .catch(function () { return { error: 'You seem to be offline. Check your connection and try again.' }; });
  }
  function say(form, text, good) { var m = $('.formmsg', form); m.textContent = text; m.classList.toggle('good', !!good); }

  /* trial and "tell me" forms */
  $$('form[data-mail]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var b = $('button', f), input = $('input[type=email]', f);
      say(f, ''); input.removeAttribute('aria-invalid');
      if (!input.checkValidity()) { input.setAttribute('aria-invalid', 'true'); input.focus(); return say(f, 'Enter a valid email address.'); }
      b.disabled = true;
      send(f.dataset.mail, new FormData(f)).then(function (r) {
        b.disabled = false;
        if (r.error) { if (r.field) input.setAttribute('aria-invalid', 'true'); return say(f, r.error); }
        if (r.url) { location.href = r.url; return; }
        f.classList.add('sent'); say(f, f.dataset.done || 'Done.', true);
      });
    });
  });

  /* checkout */
  var pay = $('form[data-pay]');
  if (pay) {
    var applied = '', btn = $('button[type=submit]', pay), plan = pay.dataset.plan;
    var totals = function (t) { $$('[data-total]').forEach(function (n) { n.textContent = t; }); }, full = $('[data-total]').textContent;
    var apply = function () {
      var code = $('#coupon').value.trim(), off = $('[data-off]');
      if (!code) { applied = ''; off.hidden = true; totals(full); say(pay, ''); return; }
      var d = new FormData(); d.append('plan', plan); d.append('coupon', code);
      send('coupon', d).then(function (r) {
        if (r.error) { applied = ''; off.hidden = true; totals(full); return say(pay, r.error); }
        applied = r.code; off.hidden = false; $('dd', off).textContent = '−' + r.off; totals(r.total); say(pay, r.percent + '% off applied.', true);
      });
    };
    $('[data-apply]').addEventListener('click', apply);
    $('#coupon').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
    pay.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var em = $('#email');
      em.removeAttribute('aria-invalid');
      if (!em.checkValidity() || !em.value) { em.setAttribute('aria-invalid', 'true'); em.focus(); return say(pay, 'Enter a valid email address. Your licence is tied to it.'); }
      if (!window.Razorpay) return say(pay, 'The payment window could not load. Turn off your ad blocker for this page, or check your connection, then reload.');
      say(pay, ''); btn.disabled = true;
      var d = new FormData(); d.append('plan', plan); d.append('email', em.value); d.append('name', $('#name').value); d.append('coupon', applied);
      send('order', d).then(function (o) {
        if (o.error) { btn.disabled = false; return say(pay, o.error); }
        var box = new window.Razorpay({
          key: o.key, order_id: o.order_id, amount: o.amount, currency: o.currency, name: o.name, description: o.description,
          prefill: { email: o.email, name: o.buyer }, theme: { color: '#2b3bff' },
          modal: { ondismiss: function () { btn.disabled = false; say(pay, 'Payment not finished. Nothing was charged.'); } },
          handler: function (r) {
            say(pay, 'Payment received. Preparing your licence…', true);
            var v = new FormData(); Object.keys(r).forEach(function (k) { v.append(k, r[k]); });
            send('verify', v).then(function (x) { if (x.url) location.href = x.url; else { btn.disabled = false; say(pay, x.error); } });
          },
        });
        box.on('payment.failed', function (r) { say(pay, (r.error && r.error.description) || 'The payment did not go through. Try another way to pay.'); });
        box.open();
      });
    });
  }

  $$('[data-copy]').forEach(function (b) {
    var html = b.innerHTML;
    b.addEventListener('click', function () {
      navigator.clipboard.writeText(b.dataset.copy).then(function () { b.textContent = 'Copied'; setTimeout(function () { b.innerHTML = html; }, 1600); });
    });
  });
  /* an order that is still being confirmed: look again, slower each time */
  if ($('[data-wait]')) { var n = +(sessionStorage.getItem('w') || 0); if (n < 12) setTimeout(function () { sessionStorage.setItem('w', n + 1); location.reload(); }, 4000 + n * 2500); } else sessionStorage.removeItem('w');

  /* the buy bar on phones appears after the first screen and leaves at the prices */
  var bar = $('.sticky'), price = $('#pricing');
  if (bar && price && 'IntersectionObserver' in window) {
    var past = false, at = false, upd = function () { bar.classList.toggle('on', past && !at); };
    new IntersectionObserver(function (x) { past = !x[0].isIntersecting; upd(); }).observe($('.phero'));
    new IntersectionObserver(function (x) { at = x[0].isIntersecting; upd(); }).observe(price);
  }
})();

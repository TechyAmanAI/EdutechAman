/* The live product demos: caption stage, style wall, silence cutter, Fable timeline. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var calm = matchMedia('(prefers-reduced-motion: reduce)').matches, C = window.CFX;
  var LINES = { en: 'Every creator should find what makes their story different', hi: 'yeh trick sach mein kaam karti hai bhai bas try karo', bn: 'এটা সত্যিই কাজ করে শুধু নিজের গল্পটা বলো' };
  var GF = 'https://fonts.googleapis.com/css2?display=swap&family=';
  function font(q) { var l = document.createElement('link'); l.rel = 'stylesheet'; l.href = GF + q; document.head.appendChild(l); }
  function el(tag, cls, txt) { var n = document.createElement(tag); if (cls) n.className = cls; if (txt != null) n.textContent = txt; return n; }
  function seen(node, fn, margin) { new IntersectionObserver(function (x) { fn(x[x.length - 1].isIntersecting); }, { rootMargin: margin || '120px' }).observe(node); }

  /** Words -> timed captions, the way a speaking voice would pace them. */
  function chunks(text, preset, lang) {
    var max = preset.layout.words || 4, w = text.trim().split(/\s+/).slice(0, 24), out = [], t = 0;
    for (var i = 0; i < w.length; i += max) {
      var ws = w.slice(i, i + max).map(function (x) { var s = t; t += 0.2 + x.length * 0.045; return { text: x, start: s, end: t }; });
      C.chunker.autoEmphasis(ws, lang);
      out.push({ start: ws[0].start, end: t + 0.3, words: ws });
      t += 0.3;
    }
    return out;
  }
  function play(node, preset, text, lang, scale, width) {
    var o = { preset: preset, chunks: chunks(text, preset, lang), width: width || node.clientWidth, scale: scale, hold: 0.8, paused: false };
    C.preview.mount(node, o);
    if (calm) setTimeout(function () { o.still = o.paused = true; }, 1500); // show one finished caption, then hold still
    return o;
  }

  if ($('[data-shorts]')) font('Anton&family=Instrument+Serif:ital@1');
  if (C && C.showcase) {
    font('Montserrat:ital,wght@0,900;1,900&family=Inter:ital,wght@0,500;0,600;0,700;0,800;1,600&family=Instrument+Serif:ital@1&family=Anton&family=JetBrains+Mono:wght@600');
    $$('[data-stage]').forEach(function (st) {
      var cap = $('[data-cap]', st), picks = $('[data-picks]', st), line = $('#line', st), form = $('[data-typer]', st);
      var cur = C.showcase[0], lang = 'en', opts = null, touched = false, timer = 0, vis = true;
      var draw = function () {
        var w = Math.min(cap.clientWidth, 1240), k = w < 620 ? 1 : w < 900 ? 0.78 : +st.dataset.scale;
        cap.textContent = ''; var box = el('div', 'capbox'); cap.appendChild(box);
        opts = play(box, cur, line.value || LINES[lang], lang, k, w);
        opts.paused = !vis;
      };
      C.showcase.slice(0, 8).forEach(function (p, i) {
        var b = el('button', '', p.name); b.type = 'button'; b.style.setProperty('--c', p.accent); b.setAttribute('aria-pressed', i ? 'false' : 'true');
        b.addEventListener('click', function () { touched = true; pick(i); });
        picks.appendChild(b);
      });
      function pick(i) { cur = C.showcase[i]; $$('button', picks).forEach(function (b, j) { b.setAttribute('aria-pressed', j === i ? 'true' : 'false'); }); draw(); }
      form.addEventListener('submit', function (e) { e.preventDefault(); touched = true; draw(); });
      line.addEventListener('input', function () { touched = true; clearTimeout(timer); timer = setTimeout(draw, 350); });
      $$('[data-langs] button', st).forEach(function (b) {
        b.addEventListener('click', function () {
          lang = b.dataset.l; touched = true;
          $$('[data-langs] button', st).forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
          if (lang === 'bn') font('Hind+Siliguri:wght@500;600;700&family=Baloo+Da+2:wght@600;800&family=Tiro+Bangla:ital@1');
          line.value = LINES[lang]; line.lang = lang === 'bn' ? 'bn' : 'en'; draw();
        });
      });
      draw();
      if (document.fonts) document.fonts.ready.then(draw);
      seen(st, function (v) { vis = v; if (opts) opts.paused = !v || !!opts.still; });
      var lw = innerWidth; addEventListener('resize', function () { if (innerWidth !== lw) { lw = innerWidth; clearTimeout(timer); timer = setTimeout(draw, 200); } });
      if (!calm) { var n = 0; setInterval(function () { if (!touched && vis && !document.hidden) pick(n = (n + 1) % 8); }, 6500); }
    });

    $$('[data-wall]').forEach(function (wall) {
      var says = ['stop waiting for perfect', 'the second take was better', 'nobody remembers the gear', 'three edits a week works'];
      C.showcase.forEach(function (p, i) {
        var c = el('figure', 'look'), s = el('div', 'screen'), b = el('div', 'capbox'); s.style.setProperty('--c', p.accent);
        s.setAttribute('aria-hidden', 'true'); s.appendChild(b); c.appendChild(s); c.appendChild(el('figcaption', '', p.name)); wall.appendChild(c);
        var o = null;
        seen(c, function (v) { if (v && !o) { var q = JSON.parse(JSON.stringify(p)); q.layout.y = 0.5; o = play(b, q, says[i % 4], 'en', 1.05); } else if (o) o.paused = !v || !!o.still; }, '40px');
      });
    });
  }

  /* ---- silence cutter: [speech, pause after it] in seconds; r = a repeated take */
  $$('[data-cutter]').forEach(function (box) {
    var D = [[3.1, 0.4], [4.2, 1.3], [2.2, 0.7, 'r'], [2.6, 0.5], [5.1, 1.8], [1.9, 0.35], [3.6, 0.9], [2.4, 1.1, 'r'], [2.7, 0.6], [4.4, 1.5]];
    var track = $('.track', box), range = $('[data-range]', box), rep = $('[data-repeat]', box), total = 0, seed = 7, bits = [];
    var rnd = function () { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };
    D.forEach(function (d) {
      total += d[0] + d[1];
      var s = el('div', 'sp' + (d[2] ? ' rep' : ''));
      for (var i = 0, n = Math.round(d[0] * 5); i < n; i++) { var b = el('i'); b.style.height = (22 + 70 * rnd() * Math.sin(Math.PI * (i + 1) / (n + 1)) + 8 * rnd()).toFixed(0) + '%'; s.appendChild(b); }
      track.appendChild(s); var p = el('div', 'pa'); track.appendChild(p); bits.push([d, s, p]);
    });
    var fmt = function (x) { return x.toFixed(1) + ' s'; };
    function run() {
      var min = +range.value, left = 0;
      bits.forEach(function (x) {
        var d = x[0], gone = d[2] && rep.checked, cut = d[1] > min, keep = gone ? 0 : cut ? 0.2 : d[1], sp = gone ? 0 : d[0];
        x[1].style.flexGrow = sp; x[1].classList.toggle('gone', !!gone); x[2].style.flexGrow = keep; x[2].classList.toggle('cut', cut); left += sp + keep;
      });
      $('[data-out]', box).textContent = min.toFixed(1) + ' s'; $('[data-before]', box).textContent = fmt(total); $('[data-after]', box).textContent = fmt(left);
      track.style.setProperty('--w', (left / total * 100).toFixed(1) + '%');
    }
    range.addEventListener('input', run); rep.addEventListener('change', run);
    bits.forEach(function (x) { x[1].style.flexGrow = x[0][0]; x[2].style.flexGrow = x[0][1]; });
    $('[data-before]', box).textContent = $('[data-after]', box).textContent = fmt(total);
    var done = false; seen(box, function (v) { if (v && !done) { done = true; setTimeout(run, calm ? 0 : 700); } }, '-120px');
  });

  /* ---- captions on the example shorts: the spoken word lights up */
  $$('.kara, [data-kara]').forEach(function (k) {
    var w = $$('span', k), i = 0; if (!w.length) return;
    w[0].classList.add('on'); if (calm) return;
    var v = false; seen(k, function (x) { v = x; });
    setInterval(function () { if (!v || document.hidden) return; w[i].classList.remove('on'); i = (i + 1) % w.length; w[i].classList.add('on'); }, 420);
  });

  /* ---- Fable timeline: an interest curve with five peaks, linked to the five shorts */
  $$('[data-reel]').forEach(function (reel) {
    var P = [0.094, 0.232, 0.480, 0.656, 0.882], svg = $('svg', reel), pins = $('.pins', reel), shorts = $$('[data-i]', reel.parentNode), d = 'M0 120', N = 200, touched = false, cur = 0, vis = false;
    for (var i = 0; i <= N; i++) {
      var x = i / N, y = 0.16 + 0.07 * Math.sin(x * 61) + 0.06 * Math.sin(x * 137 + 1) + 0.04 * Math.sin(x * 263);
      P.forEach(function (p, j) { y += (0.5 + 0.06 * (j % 3)) * Math.exp(-Math.pow((x - p) / 0.017, 2)); });
      d += ' L' + (x * 1000).toFixed(1) + ' ' + (118 - 112 * Math.min(1, Math.max(0.03, y))).toFixed(1);
    }
    svg.innerHTML = '<path d="' + d + ' L1000 120Z"/>';
    P.forEach(function (p, j) {
      var b = el('button'); b.type = 'button'; b.style.left = p * 100 + '%'; b.setAttribute('aria-label', 'Moment ' + (j + 1) + ', ' + $('figcaption b', shorts[j]).textContent);
      ['click', 'mouseenter', 'focus'].forEach(function (t) { b.addEventListener(t, function () { touched = true; show(j); }); }); pins.appendChild(b);
    });
    shorts.forEach(function (s, j) { s.addEventListener('mouseenter', function () { touched = true; show(j); }); });
    function show(j) { cur = j; shorts.forEach(function (s, k) { s.classList.toggle('on', k === j); }); $$('button', pins).forEach(function (b, k) { b.classList.toggle('on', k === j); }); }
    show(2); seen(reel, function (v) { vis = v; });
    if (!calm) setInterval(function () { if (!touched && vis && !document.hidden) show((cur + 1) % 5); }, 2600);
  });
})();

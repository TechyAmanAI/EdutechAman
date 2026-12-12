<?php if (!defined('STORE')) exit;
$foot = '<script src="' . e(asset('js/captions.js')) . '" defer></script><script src="' . e(asset('js/demos.js')) . '" defer></script>';
$buy = can_buy($p); ?>
<section class="phero wrap">
 <div class="apps"><img src="<?= e(asset('img/ae.png')) ?>" alt="After Effects" width="46" height="46"><img src="<?= e(asset('img/pr.png')) ?>" alt="Premiere Pro" width="46" height="46"></div>
 <h1>Select a clip. Get finished, animated captions.</h1>
 <p class="lead">CapsyFX listens to your footage, cuts the dead air and animates every word, inside After Effects and Premiere Pro. Then you can still change anything.</p>
 <div class="acts"><a class="btn lime" href="#pricing"><?= $buy ? 'Get CapsyFX' : 'See plans' ?></a><span>From ₹149 a month, paid yearly</span></div>
</section>
<section class="wrap">
 <div class="stage" data-stage data-scale=".62" data-langs="1">
  <div class="set"><div class="glow"></div><img src="<?= e(asset('img/aman.webp')) ?>" alt="Aman Khan on camera, arms open" width="1374" height="878" fetchpriority="high"></div>
  <div class="cap" data-cap aria-hidden="true"></div>
  <div class="langs" data-langs role="group" aria-label="Caption language"><button type="button" data-l="en" aria-pressed="true">English</button><button type="button" data-l="hi" aria-pressed="false">Hinglish</button><button type="button" data-l="bn" aria-pressed="false">বাংলা</button></div>
  <form class="typer" data-typer><label for="line">Type a line and watch it get captioned</label><div><input id="line" maxlength="90" value="Every creator should find what makes their story different" autocomplete="off" spellcheck="false"><button class="btn lime" type="submit">Caption it</button></div></form>
  <div class="picks" data-picks role="group" aria-label="Caption style"></div>
 </div>
</section>

<section class="wrap split cutsec">
 <div class="copy"><h2>The pauses go first.</h2><p>Drag the slider. Anything quieter than your limit, for longer than your limit, gets cut. Repeated takes go too: CapsyFX keeps the last, cleanest one.</p></div>
 <div class="cutter" data-cutter>
  <div class="track" aria-hidden="true"></div>
  <div class="read"><p><b data-before></b><span>as recorded</span></p><p><b class="limetx" data-after></b><span>after the cut</span></p></div>
  <label>Cut pauses longer than <output data-out>0.5 s</output><input type="range" min="0.3" max="2" step="0.1" value="0.5" data-range></label>
  <label class="sw"><input type="checkbox" checked data-repeat><i></i>Remove repeated takes</label>
 </div>
</section>

<section class="wrap looks"><div class="headrow"><h2>A hundred and twenty looks. Twelve of them, live.</h2><p>Thirty designs in four colour palettes each, for English, Hinglish, Bengali, and Bengali in Roman letters. Build your own in the Composer, or save the look of your own After Effects layers as a style.</p></div>
 <div class="wall" data-wall></div>
</section>

<section class="wrap split panelsec">
 <div class="shotcol"><img src="<?= e(asset('img/panel-edit.webp')) ?>" alt="The Edit step in CapsyFX, with each caption's words and highlights" width="940" height="1800" loading="lazy"></div>
 <div class="copy"><h2>Nothing is baked in.</h2><p>Every caption lands on your timeline as a real, editable item. In After Effects each row is its own text layer. In Premiere Pro they're motion graphics you can open in Essential Graphics.</p>
  <dl><div><dt>Fix a word</dt><dd>Click it in the panel and the timeline updates.</dd></div><div><dt>Move the highlight</dt><dd>Choose which word pops in each caption.</dd></div><div><dt>Change the look</dt><dd>Restyle every caption at once, whenever you like.</dd></div><div><dt>Translate</dt><dd>Turn Urdu speech into English captions, for example, without leaving the panel.</dd></div></dl></div>
</section>

<section class="wrap langsec"><h2>Hinglish the way people type it.</h2>
 <div class="langrow"><p class="say">yeh trick sach mein <b>kaam karti hai</b></p><p class="say">এটা সত্যিই <b>কাজ করে</b></p><p class="say">eta sotti <b>kaj kore</b></p></div>
 <p class="lead">Animated styles for English, Hinglish, Bengali and Bengali in Roman letters. Clean basic captions in 89 more languages, including Hindi, Urdu, Tamil, Telugu, Marathi, Arabic, Spanish and Japanese.</p></section>

<section class="wrap pricing" id="pricing"><div class="headrow"><h2>One plugin, two ways to pay.</h2><p>Both plans include everything, for After Effects and Premiere Pro, on two computers, with updates while your plan runs. Nothing renews by itself.</p></div><?= plans_block($p) ?></section>

<section class="wrap specs"><h2>What you need</h2><dl>
 <div><dt>Computer</dt><dd>Windows 10 or 11, 64-bit. No Mac version yet.</dd></div>
 <div><dt>Adobe app</dt><dd>After Effects 2021 or newer, or Premiere Pro 2022 or newer.</dd></div>
 <div><dt>Disk space</dt><dd>About 5 GB for every language pack and translation. You can start captioning after the first 800 MB or so.</dd></div>
 <div><dt>Internet</dt><dd>For the first download and a licence check every few weeks. Captions are made offline.</dd></div>
 <div><dt>Premium styles</dt><dd>Five extra designs work in After Effects only, with Latin letters. Some need Deep Glow 2, Shadow Studio 3 or TextEvo for their full look. Those are sold by others and not included.</dd></div>
</dl></section>

<section class="wrap faq"><h2>Good questions</h2><div>
 <details><summary>How accurate is it?</summary><p>It depends on the recording. Clear speech comes out close to clean, and you can fix any word by clicking it. Names you use often can go in a "Names &amp; terms" list, so they come out right every time.</p></details>
 <details><summary>What happens when my plan ends?</summary><p>The panel locks until you renew. Captions already on your timelines are normal layers, so your projects stay exactly as they are.</p></details>
 <details><summary>Can I move my licence to a new computer?</summary><p>Yes. Deactivate it on the old one in Settings, then sign in on the new one. Two computers can be active at a time.</p></details>
 <details><summary>Why does Windows show a warning when I install?</summary><p>The installer isn't code-signed yet, so Windows doesn't recognise it. Choose More info, then Run anyway. Only install the file you download from this site.</p></details>
</div></section>
<?php if ($buy): ?><div class="sticky"><span><b>CapsyFX</b> from ₹149 a month</span><a class="btn lime" href="#pricing">Get it</a></div><?php endif ?>

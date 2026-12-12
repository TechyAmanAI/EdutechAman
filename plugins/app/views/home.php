<?php if (!defined('STORE')) exit;
$list = products(); $foot = '<script src="' . e(asset('js/captions.js')) . '" defer></script><script src="' . e(asset('js/demos.js')) . '" defer></script>'; ?>
<section class="hero wrap">
 <h1>Plugins and apps that do the slow parts of editing.</h1>
 <div class="side"><p>I'm Aman, a motion designer. I build these for my own edits first, then sell them here. They run on your computer, so your footage stays with you.</p>
 <div class="acts"><a class="btn" href="#tools">See the tools</a></div></div>
</section>
<section class="wrap" aria-label="Live caption demo">
 <div class="stage" data-stage data-scale=".62">
  <div class="set"><div class="glow"></div><img src="<?= e(asset('img/aman.webp')) ?>" alt="Aman Khan on camera, arms open" width="1374" height="878" fetchpriority="high"></div>
  <div class="cap" data-cap aria-hidden="true"></div>
  <form class="typer" data-typer><label for="line">Type a line and watch it get captioned</label><div><input id="line" maxlength="90" value="Every creator should find what makes their story different" autocomplete="off" spellcheck="false"><button class="btn lime" type="submit">Caption it</button></div></form>
  <div class="picks" data-picks role="group" aria-label="Caption style"></div>
 </div>
 <p class="under">This is the caption engine from CapsyFX, running in your browser. <a href="<?= e(url('capsyfx')) ?>">See what it does in After Effects and Premiere Pro</a></p>
</section>

<section class="wrap tools" id="tools">
<?php foreach ($list as $p): $v = $p['d']['view'] ?? ''; ?>
<?php if ($v === 'capsyfx'): ?>
 <article class="tool t-capsy"><div class="copy"><div class="who"><?= mark($p) ?><div><h2><?= e($p['name']) ?></h2><p><?= e($p['d']['kind']) ?></p></div></div>
  <p class="big">Select a clip. Get captions you'd have spent the evening animating.</p>
  <ul><li>120 animated looks, every word still editable</li><li>Cuts silences and repeated takes</li><li>English, Hinglish and Bengali, plus 89 more languages</li></ul>
  <div class="buy"><a class="btn lime" href="<?= e(url($p['slug'])) ?>">See <?= e($p['name']) ?></a><span><?= e(price_line($p)) ?></span></div></div>
  <div class="shot two"><img src="<?= e(asset('img/panel-style.webp')) ?>" alt="The CapsyFX panel showing caption styles" width="940" height="1800" loading="lazy"><img src="<?= e(asset('img/panel-cut.webp')) ?>" alt="The CapsyFX panel marking silences to cut" width="940" height="1800" loading="lazy"></div>
 </article>
<?php elseif ($v === 'fable'): ?>
 <article class="tool t-fable"><div class="copy"><div class="who"><?= mark($p) ?><div><h2><?= e($p['name']) ?></h2><p><?= e($p['d']['kind']) ?></p></div></div>
  <p class="big">A three-hour podcast goes in. This week's shorts come out.</p>
  <div class="buy"><a class="btn ember" href="<?= e(url($p['slug'])) ?>"><?= can_try($p) ? 'Try it free for ' . (int)$p['trial_days'] . ' days' : 'See ' . e($p['name']) ?></a><span><?= can_try($p) ? 'then ' : ($p['trial_days'] ? (int)$p['trial_days'] . ' days free, then ' : '') ?><?= e(price_line($p)) ?></span></div></div>
  <?php include __DIR__ . '/_shorts.php' ?>
 </article>
<?php else: ?>
 <article class="tool t-any" style="--a:<?= e($p['d']['accent'] ?? '#2b3bff') ?>;--b:<?= e($p['d']['bg'] ?? '#0e0e10') ?>"><div class="copy"><div class="who"><?= mark($p) ?><div><h2><?= e($p['name']) ?></h2><p><?= e($p['d']['kind'] ?? '') ?></p></div></div>
  <p class="big"><?= e($p['d']['tagline'] ?? '') ?></p>
  <div class="buy"><a class="btn white" href="<?= e(url($p['slug'])) ?>">See <?= e($p['name']) ?></a><span><?= e(price_line($p)) ?></span></div></div>
  <?php if (!empty($p['d']['image'])): ?><div class="shot"><img src="<?= e(url('media/' . $p['d']['image'])) ?>" alt="" loading="lazy"></div><?php endif ?>
 </article>
<?php endif; endforeach ?>
 <div class="next"><div><h2>More tools are on the bench.</h2><p>One email when something new is ready. Nothing else.</p></div><?= email_form('notify', 'new-tools', 'Tell me', 'Done. You will hear from me when the next one is ready.') ?></div>
</section>

<section class="wrap how"><h2>Buying takes about a minute.</h2>
 <div class="steps"><div><h3>Pay how you like</h3><p>UPI, card or netbanking through Razorpay. I never see your card details.</p></div><div><h3>Get your licence</h3><p>It appears on screen and lands in your inbox, next to the download button.</p></div><div><h3>Start cutting</h3><p>Install, sign in with your email, and go. One licence covers two computers.</p></div></div>
 <p class="plainnote">No automatic charges. Your plan simply ends unless you choose to renew it.</p>
</section>

<section class="wrap maker"><h2>Six years of client edits taught me which hours are worth getting back.</h2>
 <div><p>I've delivered more than 250 projects: launch films, TV commercials, reels. The same jobs ate my evenings every time. Captions. Silences. Hunting through a long recording for the one good minute.</p><p>So I automated them, and kept the parts that need a human eye editable.</p><a class="more" href="/">See my work <?= icon('arrow') ?></a></div>
</section>

<section class="wrap faq"><h2>Before you buy</h2><div>
 <details><summary>Do you charge me automatically every month?</summary><p>No. You pay once for the time you pick. I email you before it runs out, and you decide whether to renew. Renewing early adds to the time you have left.</p></details>
 <details><summary>Does my footage get uploaded anywhere?</summary><p>Your videos are processed on your own computer. The internet is needed to download the tools the first time, to check your licence, and to fetch a video if you paste a link.</p></details>
 <details><summary>Does it work on a Mac?</summary><p>Not yet. Both tools are for Windows today. Leave your email above and I'll tell you when that changes.</p></details>
 <details><summary>What if it doesn't work on my computer?</summary><p>Write to me and I'll help you fix it. If we can't, you get your money back. The details are in <a href="<?= e(url('refunds')) ?>">Refunds and delivery</a>.</p></details>
</div></section>
<?php unset($p); ?>

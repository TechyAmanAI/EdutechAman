<?php if (!defined('STORE')) exit; $d = $p['d']; $try = can_try($p); ?>
<section class="phero wrap mid" style="--a:<?= e($d['accent'] ?? '#2b3bff') ?>">
 <div class="apps"><?= mark($p) ?></div>
 <h1><?= e($p['name']) ?></h1>
 <p class="lead"><?= e($d['tagline'] ?? '') ?></p>
 <?php if ($try): ?><?= email_form('trial', $p['slug'], 'Start ' . (int)$p['trial_days'] . ' free days') ?><p class="tiny">No card needed.</p>
 <?php else: ?><div class="acts"><a class="btn" href="#pricing">See plans</a><span><?= e(price_line($p)) ?></span></div><?php endif ?>
</section>
<?php if (!empty($d['image'])): ?><section class="wrap"><img class="cover" src="<?= e(url('media/' . $d['image'])) ?>" alt="<?= e($p['name']) ?>"></section><?php endif ?>
<?php if (!empty($d['features'])): ?><section class="wrap specs"><h2>What it does</h2><dl><?php foreach ($d['features'] as $f): ?><div><dt><?= e($f[0]) ?></dt><dd><?= e($f[1]) ?></dd></div><?php endforeach ?></dl></section><?php endif ?>
<section class="wrap pricing" id="pricing"><div class="headrow"><h2>Pricing</h2><p>You pay once for the time you pick. Nothing renews by itself.</p></div><?= plans_block($p) ?></section>
<?php if (!empty($d['needs'])): ?><section class="wrap specs"><h2>What you need</h2><dl><?php foreach ($d['needs'] as $f): ?><div><dt><?= e($f[0]) ?></dt><dd><?= e($f[1]) ?></dd></div><?php endforeach ?></dl></section><?php endif ?>

<?php if (!defined('STORE')) exit;
$name = $p['name'] ?? $o['product']; $st = $o['status']; $ok = in_array($st, ['paid', 'trial'], true); $done = $ok && $o['fulfil'] === 'done'; $live = $l && $l['status'] === 'active'; ?>
<section class="wrap narrow order">
<?php if ($done && $live): ?>
 <h1><?= $st === 'trial' ? 'Your trial is running.' : 'You\'re all set.' ?></h1>
 <p class="lead"><?= e($name) ?> is yours <?= $l['expires'] ? 'until ' . e(when((int)$l['expires'])) : 'for good' ?>. We've also emailed this to <?= e($o['email']) ?>.</p>
 <?php if ($p['files']): ?><div class="files"><?php foreach ($p['files'] as $f): ?><a class="btn" href="<?= e(url("download/{$o['token']}/{$f['id']}")) ?>"><?= icon('down') ?>Download <?= e($f['label']) ?><small><?= e(trim($f['version'] . ' · ' . ($f['size'] > 1e6 ? round($f['size'] / 1e6) . ' MB' : ceil($f['size'] / 1e3) . ' KB'), ' ·')) ?></small></a><?php endforeach ?></div><?php endif ?>
 <?php if ($l['key'] !== ''): ?><div class="keybox"><div><span>Sign in with</span><b><?= e($l['email']) ?></b></div><div><span>Licence key</span><b class="key" id="key"><?= e($l['key']) ?></b><button type="button" class="btn quiet" data-copy="<?= e($l['key']) ?>"><?= icon('copy') ?>Copy</button></div></div><?php endif ?>
 <?php if (!empty($p['d']['steps'])): ?><h2>Set it up</h2><ol class="setup"><?php foreach ($p['d']['steps'] as $s): ?><li><?= e($s) ?></li><?php endforeach ?></ol><?php endif ?>
 <?php if (!empty($p['d']['trouble'])): ?><p class="plainnote"><?= e($p['d']['trouble']) ?></p><?php endif ?>
<?php elseif ($done): ?>
 <h1>This licence has ended.</h1><p class="lead">Your projects stay as they are. Pick a plan to use <?= e($name) ?> again.</p><a class="btn" href="<?= e(url($o['product'] . '#pricing')) ?>">See plans</a>
<?php elseif ($ok): ?>
 <h1>We have your order.</h1><p class="lead" data-wait>Your licence is being switched on. This page checks again by itself, and we'll email <?= e($o['email']) ?> when it's ready.</p>
<?php elseif ($st === 'refunded'): ?>
 <h1>This order was refunded.</h1><p class="lead">The money goes back to the account you paid from. Banks usually take 5 to 7 working days.</p>
<?php else: ?>
 <h1>Waiting for your payment.</h1><p class="lead" data-wait>If you've just paid, give it a moment. This page checks again by itself. If you didn't finish, nothing was charged.</p><a class="btn quiet" href="<?= e(url($o['product'])) ?>">Back to <?= e($name) ?></a>
<?php endif ?>
 <dl class="receipt"><div><dt>Order</dt><dd>#<?= (int)$o['id'] ?></dd></div><div><dt>Date</dt><dd><?= e(when((int)$o['created'])) ?></dd></div><div><dt>Plan</dt><dd><?= e($o['plan_label']) ?></dd></div><div><dt>Amount</dt><dd><?= e(inr((int)$o['amount'])) ?></dd></div><?php if ($o['rzp_payment']): ?><div><dt>Payment ID</dt><dd><?= e($o['rzp_payment']) ?></dd></div><?php endif ?></dl>
 <p class="tiny">Need help? <a href="<?= e(url('contact')) ?>">Contact me</a> and mention order #<?= (int)$o['id'] ?>.</p>
</section>

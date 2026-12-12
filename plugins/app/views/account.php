<?php if (!defined('STORE')) exit; ?>
<section class="wrap narrow account">
<?php if ($email !== ''): $ls = rows('SELECT * FROM licences WHERE email=? ORDER BY id DESC', [$email]); ?>
 <h1>My purchases</h1><form method="post" action="<?= e(url('account/out')) ?>" class="inline"><?= csrf_field() ?><p><?= e($email) ?> <button class="linkbtn">Sign out</button></p></form>
 <?php foreach ($ls as $l): $p = product($l['product'], true); if (!$p) continue; $o = row("SELECT * FROM orders WHERE licence=? AND status IN('paid','trial') ORDER BY id DESC LIMIT 1", [$l['id']]); $on = $l['status'] === 'active'; ?>
 <article class="owned"><?= mark($p) ?><div><h2><?= e($p['name']) ?></h2><p><?= $on ? ($l['trial'] ? 'Free trial' : 'Active') . ($l['expires'] ? ' until ' . e(when((int)$l['expires'])) : ', no end date') : ($l['status'] === 'revoked' ? 'Switched off' : 'Ended ' . e(when((int)$l['expires']))) ?></p></div>
  <div class="acts"><?php if ($on && $o): ?><a class="btn" href="<?= e(url('order/' . $o['token'])) ?>">Key and download</a><?php endif ?><?php if ($l['expires'] && $p['plans']): ?><a class="btn quiet" href="<?= e(url($p['slug'] . '#pricing')) ?>"><?= $on && !$l['trial'] ? 'Add time' : 'See plans' ?></a><?php endif ?></div></article>
 <?php endforeach; if (!$ls): ?><p class="lead">Nothing here yet.</p><?php endif; unset($p) ?>
<?php elseif (!empty($sent)): ?>
 <h1>Check your inbox.</h1><p class="lead">If <?= e($sent) ?> has bought something or started a trial, a sign-in link is on its way. It works for one hour.</p>
<?php else: ?>
 <h1>My purchases</h1><p class="lead">Enter the email you bought with. I'll send you a link, so there's no password to remember.</p>
 <form method="post" action="<?= e(url('account')) ?>" class="mailform"><label class="sr" for="aem">Email address</label><input id="aem" type="email" name="email" placeholder="you@email.com" autocomplete="email" required><button class="btn">Email me a link</button><p class="formmsg" role="alert"><?= e($msg ?? '') ?></p></form>
<?php endif ?>
</section>

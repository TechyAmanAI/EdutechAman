<?php if (!defined('STORE')) exit; $buy = can_buy($p); $cur = (int)$plan['id']; ?>
<section class="wrap checkout">
 <div class="sum">
  <div class="who"><?= mark($p) ?><div><h1><?= e($p['name']) ?></h1><p><?= e($p['d']['kind'] ?? '') ?></p></div></div>
  <?php if (count($p['plans']) > 1): ?><div class="swap" role="group" aria-label="Plan"><?php foreach ($p['plans'] as $x): $y = (int)$x['days'] === 365; ?>
   <a href="<?= e(url('checkout/' . $x['id'])) ?>"<?= (int)$x['id'] === $cur ? ' aria-current="true"' : '' ?>><b><?= e($x['label']) ?></b><span><?= e(inr($y ? (int)round($x['price'] / 12) : (int)$x['price'])) ?><?= $y || (int)$x['days'] === 30 ? ' a month' : '' ?></span></a><?php endforeach ?></div><?php endif ?>
  <dl><div><dt><?= e($plan['label']) ?> plan<?= (int)$plan['days'] ? ', ' . (int)$plan['days'] . ' days' : '' ?></dt><dd><?= e(inr((int)$plan['price'])) ?></dd></div>
   <div data-off hidden><dt>Discount</dt><dd></dd></div><div class="tot"><dt>Total today</dt><dd data-total><?= e(inr((int)$plan['price'])) ?></dd></div></dl>
  <ul class="ticks"><li><?= icon('check') ?>Licence and download right after you pay</li><li><?= icon('check') ?>Works on two computers</li><li><?= icon('check') ?>No automatic renewal</li></ul>
 </div>
 <div class="payform">
 <?php if ($buy): ?>
  <?php if (pay_test()): ?><p class="testnote">Razorpay is in test mode. Only you can see this page, and no real money moves.</p><?php endif ?>
  <form data-pay data-plan="<?= $cur ?>" novalidate>
   <label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e(account_email()) ?>"><p class="hint">Check the spelling. Your licence is tied to this address.</p>
   <label for="name">Name</label><input id="name" name="name" autocomplete="name" maxlength="80">
   <details class="code"><summary>I have a discount code</summary><div><label class="sr" for="coupon">Discount code</label><input id="coupon" name="coupon" maxlength="40" autocomplete="off"><button type="button" class="btn quiet" data-apply>Apply</button></div></details>
   <p class="formmsg" role="alert"></p>
   <button class="btn" type="submit">Pay <span data-total><?= e(inr((int)$plan['price'])) ?></span></button>
   <p class="tiny">UPI, cards and netbanking through Razorpay. By paying you agree to the <a href="<?= e(url('terms')) ?>" target="_blank">terms</a> and <a href="<?= e(url('refunds')) ?>" target="_blank">refund policy</a>.</p>
  </form>
 <?php else: ?><h2>Checkout opens soon</h2><p>Leave your email and you will hear first.</p><?= email_form('notify', $p['slug'], 'Tell me', 'Thanks. We will email you when it opens.') ?><?php endif ?>
 </div>
</section>
<?php if ($buy) $foot = '<script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>'; ?>

<?php if (!defined('STORE')) exit;
/* Five example shorts, drawn in the page. Each shows one hook style and one caption style from Fable Clips. */
$me = e(asset('img/aman.webp'));
$S = [
 ['depth', '0:12:40', 'Behind speaker', '<span class="hk lead">Small changes, big</span><span class="hk big">RESULTS</span>', 'nobody sees the boring days'],
 ['hero', '0:31:05', 'One giant word', '<span class="hk lead">The secret to</span><span class="hk big">GROWING</span>', 'post it before it feels ready'],
 ['high', '1:04:22', 'Marker swipe', '<span class="hk lead">This small</span><span class="hk big">habit saves hours</span>', 'I batch every edit on Monday'],
 ['serif', '1:27:51', 'Condensed italic', '<span class="hk lead">The myth of</span><span class="hk big">overnight success</span>', 'it took six years of nights'],
 ['num', '1:58:10', 'Numbered list', '<span class="hk lead">mistakes about money</span><span class="hk big">Top 3</span>', 'the second one cost me the most'],
];
?>
<div class="shorts" data-shorts>
<?php foreach ($S as $i => [$k, $t, $n, $h, $c]): ?>
 <figure class="short s-<?= $k ?>" data-i="<?= $i ?>"><div class="frame"><div class="bgx"></div><div class="hook back"><?= $h ?></div><img src="<?= $me ?>" alt="" loading="lazy" width="1374" height="878"><div class="hook front" aria-hidden="true"><?= $h ?></div><p class="kara"><?php foreach (explode(' ', $c) as $w): ?><span><?= e($w) ?></span> <?php endforeach ?></p></div><figcaption><b><?= e($n) ?></b><span><?= $t ?></span></figcaption></figure>
<?php endforeach ?>
</div>

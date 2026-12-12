<?php if (!defined('STORE')) exit;
$world = in_array($world ?? '', ['capsyfx', 'fable'], true) ? $world : 'plain';
$bg = ['plain' => '#fafaf9', 'capsyfx' => '#0C0E0A', 'fable' => '#140C12'][$world];
$full = $title . ' | ' . setting('store_name'); $here = abs_url($GLOBALS['path'] ?? '');
$desc = $desc ?? 'Plugins and apps for video editors, made by motion designer Aman Khan.';
$nav = products(); $mail = setting('support_email'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($here) ?>">
<meta name="theme-color" content="<?= $bg ?>">
<meta property="og:type" content="website"><meta property="og:title" content="<?= e($full) ?>"><meta property="og:description" content="<?= e($desc) ?>"><meta property="og:url" content="<?= e($here) ?>"><meta property="og:image" content="<?= e(abs_url('assets/img/share-' . $world . '.jpg')) ?>"><meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/store.css')) ?>">
<?= $head ?? '' ?>
</head>
<body class="w-<?= $world ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="nav"><div class="bar">
 <a class="logo" href="<?= e(url()) ?>"><i></i><?= e(setting('store_name')) ?></a>
 <?php if (empty($bare)): ?><nav aria-label="Main"><?php foreach (array_slice($nav, 0, 4) as $n): ?><a href="<?= e(url($n['slug'])) ?>"<?= ($p['slug'] ?? '') === $n['slug'] ? ' aria-current="page"' : '' ?>><?= e($n['name']) ?></a><?php endforeach ?></nav>
 <a class="mine" href="<?= e(url('account')) ?>">My purchases</a><?php if (($p['plans'] ?? []) && $p['status'] === 'live'): ?><a class="btn" href="#pricing"><?= can_buy($p) ? 'Get ' . e($p['name']) : 'See plans' ?></a><?php endif ?><?php else: ?><a class="mine" href="<?= e(url($p['slug'])) ?>">Back<span> to <?= e($p['name']) ?></span></a><?php endif ?>
</div></header>
<main id="main"><?= $body ?></main>
<?php if (empty($bare)): ?>
<footer class="foot"><div class="wrap">
 <div class="footgrid">
  <div><a class="logo" href="<?= e(url()) ?>"><i></i><?= e(setting('store_name')) ?></a><p>Made by Aman Khan, a motion designer who edits for a living.</p></div>
  <div><h2>Tools</h2><?php foreach ($nav as $n): ?><a href="<?= e(url($n['slug'])) ?>"><?= e($n['name']) ?></a><?php endforeach ?><a href="<?= e(url('account')) ?>">My purchases</a></div>
  <div><h2>Help</h2><a href="<?= e(url('contact')) ?>">Contact</a><a href="<?= e(url('refunds')) ?>">Refunds and delivery</a><a href="<?= e(url('terms')) ?>">Terms</a><a href="<?= e(url('privacy')) ?>">Privacy</a></div>
  <div><h2>Reach me</h2><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a><?php if (setting('whatsapp')): ?><a href="https://wa.me/<?= e(setting('whatsapp')) ?>" rel="noopener">WhatsApp</a><?php endif ?><a href="/">Portfolio</a></div>
 </div>
 <p class="fine">© <?= date('Y') ?> <?= e(setting('business_name')) ?>. Adobe, After Effects and Premiere Pro are trademarks of Adobe Inc. These tools are not made or endorsed by Adobe.</p>
</div></footer>
<?php endif ?>
<script>window.STORE=<?= json_encode(['base' => BASE], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<script src="<?= e(asset('js/store.js')) ?>" defer></script>
<?= $foot ?? '' ?>
</body>
</html>

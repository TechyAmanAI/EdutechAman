<?php if (!defined('STORE')) exit; $b = e(setting('business_name')); $m = e(setting('support_email')); $ml = "<a href=\"mailto:$m\">$m</a>"; $ad = setting('address'); $wa = setting('whatsapp'); ?>
<section class="wrap narrow legal"><h1><?= e($title) ?></h1>
<?php if ($which === 'contact'): ?>
 <p class="lead">Questions before you buy, trouble installing, or an idea for the next tool: write to me.</p>
 <dl class="receipt"><div><dt>Email</dt><dd><?= $ml ?></dd></div><?php if ($wa): ?><div><dt>WhatsApp</dt><dd><a href="https://wa.me/<?= e($wa) ?>" rel="noopener">+<?= e($wa) ?></a></dd></div><?php endif ?><div><dt>Business</dt><dd><?= $b ?></dd></div><?php if ($ad): ?><div><dt>Address</dt><dd><?= nl2br(e($ad)) ?></dd></div><?php endif ?></dl>
 <p>If it's about an order, include the order number and the email you used.</p>
<?php elseif ($which === 'refunds'): ?>
 <h2>Delivery</h2><p>Everything here is software you download. There is no physical shipping. Your licence and download link appear on screen as soon as the payment is confirmed, normally within a minute, and are emailed to you. If nothing arrives within an hour, check your spam folder, then write to <?= $ml ?>.</p>
 <h2>Cancelling</h2><p>Plans end by themselves. There is no automatic renewal, so there is nothing to cancel. You keep your plan until the last day you paid for.</p>
 <h2>When you get your money back</h2><ul><li>The software does not work on a computer that meets the listed requirements, you tell us within 7 days of buying, and we cannot fix it.</li><li>You were charged twice, or charged by mistake.</li><li>You paid but the licence was never delivered.</li></ul>
 <h2>When we do not refund</h2><ul><li>You changed your mind after using the licence.</li><li>The computer or Adobe version does not meet the requirements listed on the product page.</li><li>The licence was switched off for breaking the <a href="<?= e(url('terms')) ?>">terms</a>.</li></ul>
 <h2>How to ask</h2><p>Write to <?= $ml ?> with your order number and what went wrong. We reply within 3 working days. Approved refunds go back to the way you paid, and banks usually take 5 to 7 working days. The licence stops working when it is refunded. These rules do not limit your rights under consumer law.</p>
<?php elseif ($which === 'privacy'): ?>
 <p>This page covers the store at <?= e(abs_url()) ?>, run by <?= $b ?>.</p>
 <h2>What we keep</h2><ul><li>Your email address and, if you give it, your name.</li><li>Your orders, licences and trial dates.</li><li>Your IP address for up to two days, to stop abuse of the forms.</li></ul>
 <p>Razorpay handles payments. We receive a payment ID and whether it succeeded, never your card, UPI or bank details.</p>
 <h2>What we use it for</h2><p>To deliver what you bought, send receipts and reminders before a plan ends, answer you, and keep the records the law asks for. If you leave your email for news about a tool, we use it for that only.</p>
 <h2>Who else sees it</h2><p>Razorpay, our website host, our email provider, and the licence servers that check your copy, which run on Cloudflare. We do not sell your details or show ads. Fonts on this site are loaded from Google.</p>
 <h2>Your videos</h2><p>The store never receives your videos. The tools process them on your own computer. A licence check sends your email, licence key, computer name and a scrambled ID for that computer.</p>
 <h2>Cookies</h2><p>One cookie, only when you sign in. There are no tracking or advertising cookies.</p>
 <h2>Your choices</h2><p>Ask for a copy of your data, a correction, or deletion at <?= $ml ?>. Payment records are kept as long as tax law requires.</p>
<?php else: ?>
 <p>These terms are between you and <?= $b ?>. By buying or starting a trial you agree to them.</p>
 <h2>Your licence</h2><ul><li>It lets you use the software for the time you paid for, on up to two computers at once.</li><li>You can use it for personal and client work. What you make is yours.</li><li>It is for one person. Don't share, resell or publish your licence key.</li><li>Don't copy, modify or redistribute the software, or try to get around its licence check.</li></ul>
 <h2>Payment</h2><p>Prices are in Indian rupees. You pay once for the period shown. Nothing renews automatically. Time you add early is added to what you have left.</p>
 <h2>Free trials</h2><p>One trial per person for each product. A trial ends by itself and is never charged.</p>
 <h2>Your content</h2><p>Only use recordings you own or have permission to use, and follow the rules of the sites they come from and the platforms you publish on.</p>
 <h2>Automatic results</h2><p>Transcripts, translations, cuts and clip picks are made by software and can be wrong. Check them before you publish.</p>
 <h2>Support and updates</h2><p>Updates are included while your licence runs. Adobe and other companies can change their software in ways that break a tool for a while. We work to fix that, but cannot promise it will always work with every version.</p>
 <h2>Responsibility</h2><p>Keep backups of your projects. As far as the law allows, we are not liable for lost profits or lost work, and our total liability is limited to what you paid for the licence. Nothing here limits rights the law gives you.</p>
 <h2>Law</h2><p>These terms are governed by the laws of India<?= setting('city') ? ', and disputes go to the courts at ' . e(setting('city')) : '' ?>.</p>
 <h2>Contact</h2><p><?= $ml ?></p>
<?php endif ?>
</section>

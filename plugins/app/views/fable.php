<?php if (!defined('STORE')) exit;
$foot = '<script src="' . e(asset('js/demos.js')) . '" defer></script>'; $try = can_try($p); $d = (int)$p['trial_days'];
$form = $try ? email_form('trial', $p['slug'], "Start $d free days") : email_form('notify', $p['slug'], 'Tell me when it opens', 'Thanks. We will email you when the trial opens.'); ?>
<section class="phero wrap mid">
 <h1>Fifteen hours in.<br>The best minutes out.</h1>
 <p class="lead">Give Fable Clips a podcast, a stream or a talk. It finds the moments worth watching, frames them upright, and adds the hook and the captions.</p>
 <?= $form ?>
 <p class="tiny"><?= $try ? "No card needed. Then ₹249 for 60 days, only if you want it." : 'The free trial opens soon. No card will be needed.' ?></p>
</section>
<section class="wrap wide">
 <div class="reel" data-reel><svg viewBox="0 0 1000 120" preserveAspectRatio="none" aria-hidden="true"></svg><div class="pins"></div><div class="ends"><span>0:00</span><span>Example: a 2 h 14 min podcast</span><span>2:14:00</span></div></div>
 <?php include __DIR__ . '/_shorts.php' ?>
 <p class="under">Drawn in your browser to show the styles. Hover or tap a moment on the timeline.</p>
</section>

<section class="wrap flow"><h2>You bring the recording. It does the hunting.</h2>
 <div class="steps"><div><h3>It reads all of it</h3><p>Drop in a file or paste a link, up to 15 hours long. Speech becomes text on your own computer.</p></div><div><h3>It picks the moments</h3><p>Each one is scored on its opening, its flow and its payoff, and cut on clean sentence breaks.</p></div><div><h3>It builds the short</h3><p>The camera follows whoever is talking. Two people? Each gets half the screen. Then come the hook and captions.</p></div></div></section>

<section class="wrap split teaser"><div class="copy"><h2>Every short opens with its best line.</h2><p>The strongest few seconds play first, as a teaser. Then the hook lands, and the clip starts from the beginning. Viewers know why they should stay.</p><p>Don't like a pick? Choose another line, trim the clip, or click a word to cut it out.</p></div>
 <div class="order" aria-hidden="true"><span class="o1"><b>Teaser</b>the payoff, 3 to 6 s</span><span class="o2"><b>Hook</b>one of 19 styles</span><span class="o3"><b>The clip</b>from the start</span></div></section>

<section class="wrap"><div class="counts"><p><b>27</b>animated caption styles</p><p><b>19</b>hook openings, with sound effects</p><p><b>1080p</b>exports with no watermark</p><p><b>4</b>shapes: 9:16, 1:1, 4:5 and 16:9</p></div></section>

<section class="wrap split hin"><div class="copy"><h2>Speaks Hinglish.</h2><p>Hindi speech can be written in Roman letters, the way your audience reads it. English stays English. Or keep the original script.</p></div><div class="karaoke" data-kara><span>sabse</span> <span>pehle</span> <span>apni</span> <span>audience</span> <span>ko</span> <span>samjho</span></div></section>

<section class="wrap pricing" id="pricing"><div class="headrow"><h2>Free for a week. Then pay only if it earns its place.</h2><p>Includes 150 minutes of source video every 30 days, on two computers. One minute of video uses one minute of your balance, however many shorts come out of it. Nothing renews by itself.</p></div>
 <div class="offer"><div class="plan"><h3>Free trial</h3><p class="price"><b>₹0</b> for <?= $d ?> days</p><p class="note"><?= (int)setting('fable_trial_minutes') ?> minutes of video, every feature, no card</p><?= $form = $try ? email_form('trial', $p['slug'], 'Start free') : '' ?></div><?= plans_block($p) ?></div></section>

<section class="wrap specs"><h2>What you need</h2><dl>
 <div><dt>Computer</dt><dd>Windows 10 or 11, 64-bit. No Mac version yet.</dd></div>
 <div><dt>Graphics card</dt><dd>Not required. With an NVIDIA card it is much faster and uses a larger, more accurate speech model.</dd></div>
 <div><dt>Disk space</dt><dd>About 2 GB for the app and its tools, plus room for your videos.</dd></div>
 <div><dt>Your videos</dt><dd>Only use recordings you own or have permission to use.</dd></div>
</dl></section>

<section class="wrap faq"><h2>Good questions</h2><div>
 <details><summary>Is my video uploaded to a server?</summary><p>No. The work happens on your own computer. Your account, with your email and remaining minutes, is the only thing kept online.</p></details>
 <details><summary>Do unused minutes carry over?</summary><p>No. Your balance goes back to 150 minutes every 30 days. If a video fails to process, its minutes come back.</p></details>
 <details><summary>What happens after the trial?</summary><p>Nothing is charged. Your account drops to the free plan, and your clips stay on your computer.</p></details>
 <details><summary>Why does Windows show a warning when I install?</summary><p>The installer isn't code-signed yet, so Windows doesn't recognise it. Choose More info, then Run anyway. Only install the file you download from this site.</p></details>
</div></section>

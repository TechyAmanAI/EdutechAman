<?php
/* The products the store starts with. They are copied into the database once; after that,
 * prices, plans, files and new products are managed in the store admin. */
declare(strict_types=1);
if (!defined('STORE')) exit;

function store_catalog(): array {
    return [
        ['slug' => 'capsyfx', 'name' => 'CapsyFX', 'driver' => 'capsyfx', 'trial_days' => 0,
            'plans' => [
                ['label' => 'Yearly', 'price' => 178800, 'days' => 365, 'note' => '₹149 a month, paid once a year', 'featured' => true],
                ['label' => 'Monthly', 'price' => 24900, 'days' => 30, 'note' => 'Paid one month at a time', 'featured' => false],
            ],
            'data' => ['view' => 'capsyfx', 'kind' => 'Plugin for After Effects and Premiere Pro', 'platform' => 'Windows',
                'tagline' => 'Animated captions and silence cuts, made from your clip and still editable on the timeline.', 'accent' => '#C6F432', 'bg' => '#0C0E0A',
                'steps' => ['Close After Effects and Premiere Pro, then run the installer.', 'Open your Adobe app and go to Window › Extensions › CapsyFX.', 'Sign in with your purchase email and paste the licence key.'],
                'trouble' => 'Windows may say it does not recognise the app, because the installer is not signed yet. Choose More info, then Run anyway.']],
        ['slug' => 'fable-clips', 'name' => 'Fable Clips', 'driver' => 'fable', 'trial_days' => 7,
            'plans' => [['label' => '60 days', 'price' => 24900, 'days' => 60, 'note' => '150 minutes of video every 30 days', 'featured' => true]],
            'data' => ['view' => 'fable', 'kind' => 'Windows app for long videos', 'platform' => 'Windows 64-bit',
                'tagline' => 'Turns podcasts, streams and talks into vertical shorts with hooks and captions.', 'accent' => '#FF7A3D', 'bg' => '#140C12',
                'steps' => ['Run the installer. Fable Clips opens by itself when it finishes.', 'Let it download its tools. This happens once.', 'Sign in with the same email you used here. You get a 6-digit code, no password.'],
                'trouble' => 'Windows may say it does not recognise the app, because the installer is not signed yet. Choose More info, then Run anyway.']],
    ];
}

<?php

// Pastikan direktori cache & view di /tmp tersedia (filesystem Vercel bersifat read-only)
foreach ([
    '/tmp/views',
    '/tmp/cache/data',
    '/tmp/sessions',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Teruskan seluruh request Vercel ke entry point publik Laravel
require __DIR__.'/../public/index.php';

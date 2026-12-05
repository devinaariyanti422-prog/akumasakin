<?php

// Ensure writable temp directories exist on Vercel's read-only serverless filesystem
foreach ([
    '/tmp/views',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Forward Vercel requests to Laravel's standard front controller
require __DIR__ . '/../public/index.php';

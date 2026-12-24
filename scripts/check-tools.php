<?php
declare(strict_types=1);
if (PHP_VERSION_ID < 80400) {
    fwrite(STDERR, "PHP 8.4+ required.\n");
    exit(1);
}
foreach (['intl', 'gd', 'pdo_mysql', 'fileinfo', 'zip'] as $extension) {
    if (!extension_loaded($extension)) {
        fwrite(STDERR, "Missing PHP extension: $extension\n");
        exit(1);
    }
}
echo 'PHP ', PHP_VERSION, " and required extensions verified.\n";

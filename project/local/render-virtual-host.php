<?php
declare(strict_types=1);
function fail(string $message): never {
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}
$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';
require $root . '/common/env.php';
$origin = (string) env('FRONTEND_HOST_INFO');
if (!preg_match('~^http://([a-z0-9](?:[a-z0-9.-]*[a-z0-9])?\\.localhost)$~D', $origin, $match)
    || env('BACKEND_HOST_INFO') !== $origin || env('STORAGE_HOST_INFO') !== $origin
    || env('FRONTEND_BASE_URL') !== '' || env('BACKEND_BASE_URL') !== '/backend'
    || env('STORAGE_BASE_URL') !== '/storage') {
    fail('Configure a shared http://<name>.localhost origin and base URLs empty, /backend, /storage.');
}
$socket = $argv[1] ?? '/run/php/php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-fpm.sock';
if ($argc > 2 || !preg_match('~^/run/php/[a-zA-Z0-9._-]+\\.sock$~D', $socket)
    || !preg_match('~^/[a-zA-Z0-9._ /-]+$~D', $root)) {
    fail('Invalid checkout path or FPM socket.');
}
echo strtr(file_get_contents(__DIR__ . '/virtual-host.conf.template'), [
    '@ROOT@' => $root, '@HOST@' => $match[1], '@SOCKET@' => $socket,
]);

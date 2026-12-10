<?php

declare(strict_types=1);

if (false === getenv('CI')) {
    return;
}

$root     = dirname(__DIR__);
$lockFile = $root . '/composer.lock';

if (! is_file($lockFile)) {
    return;
}

/** @var array{packages?: list<array<string, mixed>>, 'packages-dev'?: list<array<string, mixed>>} $lock */
$lock = json_decode((string) file_get_contents($lockFile), true, 512, JSON_THROW_ON_ERROR);

$repositories = [
    'webware/webware-async'         => [
        'directory' => 'webware-async',
        'url'       => 'https://github.com/webinertia/webware-async.git',
    ],
    'webware/webware-configmanager' => [
        'directory' => 'webware-configmanager',
        'url'       => 'https://github.com/webinertia/webware-configmanager.git',
    ],
    'webware/webware-console'       => [
        'directory' => 'webware-console',
        'url'       => 'https://github.com/webinertia/webware-console.git',
    ],
];

$packages = array_merge($lock['packages'] ?? [], $lock['packages-dev'] ?? []);

foreach ($packages as $package) {
    $name    = $package['name'] ?? null;
    $version = $package['version'] ?? null;

    if (! is_string($name) || ! is_string($version) || ! isset($repositories[$name])) {
        continue;
    }

    $target = dirname($root) . '/' . $repositories[$name]['directory'];

    if (is_dir($target)) {
        continue;
    }

    $branch = str_starts_with($version, 'dev-')
        ? substr($version, 4)
        : (string) preg_replace('/-dev$/', '', $version);

    exec(
        sprintf(
            'git clone --depth 1 --branch %s %s %s',
            escapeshellarg($branch),
            escapeshellarg($repositories[$name]['url']),
            escapeshellarg($target),
        ),
        $output,
        $status,
    );

    if (0 !== $status) {
        fwrite(STDERR, sprintf("Unable to clone %s at %s.\n", $name, $branch));
        exit($status);
    }
}

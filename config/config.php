<?php

declare(strict_types=1);

use App\ConfigProvider;
use Webware\Async\ConfigProvider as AsyncConfigProvider;
use Webware\ConfigManager\ConfigAggregator;
use Webware\ConfigManager\ConfigProvider as ConfigManagerConfigProvider;
use Webware\ConfigManager\Provider\ArrayProvider;
use Webware\ConfigManager\Provider\PhpFileProvider;
use Webware\Console\ConfigProvider as ConsoleConfigProvider;

// To enable or disable caching, set the `ConfigAggregator::ENABLE_CACHE` boolean in
// `config/autoload/local.php`.
$cacheConfig = [
    'config_cache_path' => 'data/cache/config-cache.php',
];

$aggregator = new ConfigAggregator([
    Laminas\View\ConfigProvider::class,
    Mezzio\LaminasView\ConfigProvider::class,
    Laminas\ServiceManager\ConfigProvider::class,
    Mezzio\Router\FastRouteRouter\ConfigProvider::class,
    Laminas\HttpHandlerRunner\ConfigProvider::class,
    // Include cache configuration
    new ArrayProvider($cacheConfig),
    Mezzio\Helper\ConfigProvider::class,
    Mezzio\ConfigProvider::class,
    Mezzio\Router\ConfigProvider::class,
    Laminas\Diactoros\ConfigProvider::class,
    ConfigManagerConfigProvider::class,
    PhpDb\ConfigProvider::class,
    PhpDb\Mysql\ConfigProvider::class,
    Webware\MessageBus\ConfigProvider::class,
    AsyncConfigProvider::class,
    ConsoleConfigProvider::class,
    Webware\TraccioAsync\ConfigProvider::class,
    // Default App module config
    ConfigProvider::class,
    Webware\Demo\Blog\ConfigProvider::class,
    // Load application config in a pre-defined order in such a way that local settings
    // overwrite global settings. (Loaded as first to last):
    //   - `global.php`
    //   - `*.global.php`
    //   - `local.php`
    //   - `*.local.php`
    new PhpFileProvider(realpath(__DIR__) . '/autoload/{{,*.}global,{,*.}local}.php'),
    // Load development config if it exists
    new PhpFileProvider(realpath(__DIR__) . '/development.config.php'),
], $cacheConfig['config_cache_path']);

return $aggregator->getMergedConfig();

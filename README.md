<p align="center">
  <img alt="FastLara" src="resources/branding/logo-banner.png" width="500">
</p>

<p align="center"><strong>FastLara Octane</strong></p>
<p align="center">High-performance application workers for Laravel.</p>

<p align="center"><strong>Fully sponsored by</strong></p>
<p align="center">
  <a href="https://layeron.dev">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="resources/branding/layeron-dark.png">
      <img alt="Layeron" src="resources/branding/layeron-light.png" width="160">
    </picture>
  </a>
</p>

## About

FastLara Octane is an optimized distribution of Laravel Octane. Applications run in long-lived workers while retaining Octane's familiar API and request lifecycle.

- Support for FrankenPHP, Swoole, Open Swoole and RoadRunner.
- Reduced worker lifecycle, event dispatch and route refresh overhead.
- Optional direct FrankenPHP execution without a resident Artisan supervisor.
- Existing worker restart, reload and stop commands.

## Installation

```bash
composer require fastlara/octane
php artisan octane:install
php artisan octane:start
```

Public Composer releases will be available after publication on Packagist. Release versions follow the corresponding upstream Octane versions.

### Migrating from Laravel Octane

If your application already requires `laravel/octane`, replace it without running an intermediate dependency update:

```bash
composer remove laravel/octane --no-update
composer require fastlara/octane --with-all-dependencies
```

Restart your workers using your existing Octane server configuration. On FrankenPHP, the standard worker stub is refreshed automatically. If you customized it, update any references to the old vendor path.

## Configuration

For supported FrankenPHP installations, enable direct runtime execution:

```dotenv
FASTLARA_OCTANE_DIRECT=1
```

Request isolation, sandboxing and support for existing Octane applications remain core requirements.

See the [Octane documentation](https://laravel.com/docs/octane) for server configuration and application compatibility.

## License

FastLara Octane builds on Laravel Octane by Taylor Otwell and the Laravel contributor community. It is an independent project and is not affiliated with or endorsed by Laravel.

Licensed under the [MIT license](LICENSE.md).

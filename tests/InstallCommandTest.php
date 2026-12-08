<?php

namespace Laravel\Octane\Tests;

use Laravel\Octane\Commands\InstallCommand;

class InstallCommandTest extends TestCase
{
    protected $environmentFile;

    protected function setUp(): void
    {
        parent::setUp();

        $this->environmentFile = sys_get_temp_dir().'/octane_install_test.env';
    }

    protected function tearDown(): void
    {
        @unlink($this->environmentFile);

        parent::tearDown();
    }

    public function test_octane_server_variable_is_updated_when_already_present()
    {
        $this->createApplication()->loadEnvironmentFrom($this->environmentFile);

        file_put_contents($this->environmentFile, "APP_NAME=Laravel\nOCTANE_SERVER=swoole\nAPP_ENV=local\n");

        (new InstallCommand)->updateEnvironmentFile('roadrunner');

        $contents = file_get_contents($this->environmentFile);

        $this->assertStringContainsString('OCTANE_SERVER=roadrunner', $contents);
        $this->assertStringNotContainsString('OCTANE_SERVER=swoole', $contents);
        $this->assertStringContainsString('APP_NAME=Laravel', $contents);
        $this->assertStringContainsString('APP_ENV=local', $contents);
    }

    public function test_octane_server_variable_is_appended_when_missing()
    {
        $this->createApplication()->loadEnvironmentFrom($this->environmentFile);

        file_put_contents($this->environmentFile, "APP_NAME=Laravel\n");

        (new InstallCommand)->updateEnvironmentFile('roadrunner');

        $this->assertStringContainsString('OCTANE_SERVER=roadrunner', file_get_contents($this->environmentFile));
    }

    public function test_frankenphp_worker_is_upgraded_without_overwriting_custom_workers()
    {
        $directory = sys_get_temp_dir().'/octane-worker-'.bin2hex(random_bytes(8));
        mkdir($directory);
        $path = $directory.'/frankenphp-worker.php';
        $this->createApplication()->usePublicPath($directory);

        try {
            $legacy = <<<'PHP'
<?php

// Set a default for the application base path and public path if they are missing...
$_SERVER['APP_BASE_PATH'] = $_ENV['APP_BASE_PATH'] ?? $_SERVER['APP_BASE_PATH'] ?? __DIR__.'/..';
$_SERVER['APP_PUBLIC_PATH'] = $_ENV['APP_PUBLIC_PATH'] ?? $_SERVER['APP_PUBLIC_PATH'] ?? __DIR__;

require __DIR__.'/../vendor/laravel/octane/bin/frankenphp-worker.php';
PHP;

            file_put_contents($path, $legacy."\n");

            (new InstallCommand)->ensureFrankenPhpWorkerIsInstalled();

            $this->assertStringContainsString('ReflectionClass', file_get_contents($path));

            $custom = $legacy."\n// Custom worker";
            file_put_contents($path, $custom);

            (new InstallCommand)->ensureFrankenPhpWorkerIsInstalled();

            $this->assertSame($custom, file_get_contents($path));
        } finally {
            @unlink($path);
            rmdir($directory);
        }
    }
}

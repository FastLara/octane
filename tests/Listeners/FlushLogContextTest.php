<?php

namespace Laravel\Octane\Listeners;

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Laravel\Octane\Events\RequestReceived;
use Laravel\Octane\Tests\TestCase;

class FlushLogContextTest extends TestCase
{
    public function test_shared_context_is_flushed()
    {
        if (version_compare(Application::VERSION, '9.0.0', '<')) {
            $this->markTestSkipped('Shared context is only supported in Laravel 9+');
        }

        [$app, $worker, $client] = $this->createOctaneContext([
            Request::create('/', 'GET'),
        ]);
        $app['router']->middleware('web')->get('/', function () {
            // ..
        });
        $log = $app['log'];
        $log->shareContext(['shared' => 'context']);

        $this->assertSame(['shared' => 'context'], $log->sharedContext());

        $worker->run();

        $this->assertSame([], $log->sharedContext());
    }

    public function test_log_context_flush_preserves_container_resolution_hooks()
    {
        [$app] = $this->createOctaneContext([]);
        $app['log']->driver();
        $calls = 0;

        $app->beforeResolving('log', function () use (&$calls) {
            $calls++;
        });

        (new FlushLogContext)->handle(new RequestReceived($app, $app, Request::create('/')));

        $this->assertSame(6, $calls);
    }
}

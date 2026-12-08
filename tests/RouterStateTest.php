<?php

namespace Laravel\Octane\Tests;

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteCollection;
use Laravel\Octane\Events\RequestReceived;
use Laravel\Octane\Listeners\GiveNewApplicationInstanceToRouter;

class RouterStateTest extends TestCase
{
    public function test_router_and_route_container_is_refreshed_across_subsequent_requests()
    {
        [$app, $worker, $client] = $this->createOctaneContext([
            Request::create('/first', 'GET'),
            Request::create('/second', 'GET'),
        ]);

        $app['router']->middleware('web')->get('/first', function (Request $request) {
            return $request->url();
        });

        $app['router']->middleware('web')->get('/second', function (Request $request) {
            return $request->url();
        });

        $worker->run();

        $this->assertEquals('http://localhost/first', $client->responses[0]->getContent());
        $this->assertEquals('http://localhost/second', $client->responses[1]->getContent());
    }

    public function test_custom_route_collection_iterator_is_used_when_refreshing_routes()
    {
        [$app] = $this->createOctaneContext([]);
        $sandbox = clone $app;
        $routes = new class extends RouteCollection
        {
            public bool $iterated = false;

            public function getIterator(): \Traversable
            {
                $this->iterated = true;

                return parent::getIterator();
            }
        };
        $sandbox->instance('routes', $routes);

        (new GiveNewApplicationInstanceToRouter)->handle(new RequestReceived($app, $sandbox, Request::create('/')));

        $this->assertTrue($routes->iterated);
    }

    public function test_routes_added_between_tasks_are_given_the_current_sandbox()
    {
        [$app, $worker] = $this->createOctaneContext([]);

        $first = $app['router']->get('/first', fn (Application $sandbox) => $sandbox === app());

        $result = $worker->handleTask(fn () => $first->bind(Request::create('/first'))->run());

        $this->assertTrue($result->result);

        $second = $app['router']->get('/second', fn (Application $sandbox) => $sandbox === app());

        $result = $worker->handleTask(fn () => $second->bind(Request::create('/second'))->run());

        $this->assertTrue($result->result);
    }
}

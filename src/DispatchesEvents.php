<?php

namespace Laravel\Octane;

use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Foundation\Application;

trait DispatchesEvents
{
    /**
     * Dispatch the given event via the given application.
     *
     * @param  mixed  $event
     */
    public function dispatchEvent(Application $app, $event): void
    {
        if (method_exists($app, 'getResolvedInstanceWithoutHooks') &&
            ($dispatcher = $app->getResolvedInstanceWithoutHooks(Dispatcher::class)) instanceof Dispatcher) {
            $dispatcher->dispatch($event);

            return;
        }

        if ($app->bound(Dispatcher::class)) {
            $app[Dispatcher::class]->dispatch($event);
        }
    }
}

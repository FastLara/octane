<?php

namespace Laravel\Octane\Listeners;

class GiveNewApplicationInstanceToViewFactory
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if (! $event->sandbox->resolved('view')) {
            return;
        }

        $view = $event->sandbox->make('view');
        $view->setContainer($event->sandbox);

        $view->share('app', $event->sandbox);
    }
}

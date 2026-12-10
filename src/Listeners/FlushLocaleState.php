<?php

namespace Laravel\Octane\Listeners;

use Carbon\Laravel\ServiceProvider as CarbonServiceProvider;
use Illuminate\Foundation\Application;

class FlushLocaleState
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        $config = $event->sandbox->make('config');

        $translator = $event->sandbox->make('translator');
        $translator->setLocale($config->get('app.locale'));
        $translator->setFallback($config->get('app.fallback_locale'));

        $provider = new CarbonServiceProvider($event->app);
        $provider->updateLocale();

        $sandbox = $event->sandbox;

        if ($sandbox::class === Application::class && method_exists($sandbox, 'getFirstMatchingProvider')) {
            $registeredProvider = $sandbox->getFirstMatchingProvider(CarbonServiceProvider::class);
            $registeredProvider?->setAppGetter(fn () => $sandbox);

            return;
        }

        foreach ($sandbox->getProviders($provider) as $registeredProvider) {
            $registeredProvider->setAppGetter(fn () => $sandbox);

            break;
        }
    }
}

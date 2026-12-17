<?php

namespace Laravel\Octane\Listeners;

use Illuminate\Routing\CompiledRouteCollection;
use Illuminate\Routing\RouteCollection;

class GiveNewApplicationInstanceToRouter
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if (! $event->sandbox->resolved('router')) {
            return;
        }

        $event->sandbox->make('router')->setContainer($event->sandbox);

        // The router gives the matched route the current container when it
        // dispatches, so refreshing every route is only needed when routes
        // are read from the collection and used directly.
        if ($event->sandbox['config']->get('octane.refresh_route_containers', true) === false) {
            return;
        }

        if (! $event->sandbox->resolved('routes')) {
            return;
        }

        $routes = $event->sandbox->make('routes');

        if ($routes instanceof CompiledRouteCollection) {
            $routes->setContainer($event->sandbox);

            foreach ((function () {
                return $this->nameCache ?? [];
            })->call($routes) as $route) {
                $route->setContainer($event->sandbox);
            }

            return;
        }

        if ($routes instanceof RouteCollection) {
            // The standard collection iterator materializes a new ArrayIterator
            // around getRoutes(). Iterate the array directly in that case.
            foreach ($routes::class === RouteCollection::class ? $routes->getRoutes() : $routes as $route) {
                $route->setContainer($event->sandbox);
            }
        }
    }
}

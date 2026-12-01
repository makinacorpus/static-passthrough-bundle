<?php

declare(strict_types=1);

use MakinaCorpus\StaticPassthroughBundle\Routing\StaticPassthroughRouteLoader;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator $routes) {
    $routes->import(StaticPassthroughRouteLoader::class . '::loadRoutes', 'service');
};

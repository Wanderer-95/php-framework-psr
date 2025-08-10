<?php

namespace Wander\Framework\Routing;

use Psr\Container\ContainerInterface;
use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Http\Exceptions\MethodNotAllowedException;
use Wander\Framework\Http\Exceptions\RouteNotFoundException;
use Wander\Framework\Http\Request;

class Router implements RouterInterface
{
    /**
     * @throws MethodNotAllowedException
     * @throws RouteNotFoundException
     */
    public function dispatch(Request $request, ContainerInterface $container): array
    {
        $handler = $request->getRouteHandler();
        $vars = $request->getRouteArgs();

        if (is_array($handler)) {
            [$controllerId, $action] = $handler;
            $controller = $container->get($controllerId);
            if (is_subclass_of($controller, AbstractController::class)) {
                $controller->setRequest($request);
            }
            $handler = [$controller, $action];
        }

        return [$handler, $vars];
    }
}

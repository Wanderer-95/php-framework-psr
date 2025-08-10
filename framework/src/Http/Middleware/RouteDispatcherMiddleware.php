<?php

namespace Wander\Framework\Http\Middleware;

use Psr\Container\ContainerInterface;
use Wander\Framework\Http\Middleware\Contracts\MiddlewareInterface;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;
use Wander\Framework\Routing\RouterInterface;

class RouteDispatcherMiddleware implements MiddlewareInterface
{
    public function __construct(
        private RouterInterface $router,
        private ContainerInterface $container
    )
    {

    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        [$routeHandler, $vars] = $this->router->dispatch($request, $this->container);
        $response = call_user_func_array($routeHandler, $vars);
        return $response;
    }
}
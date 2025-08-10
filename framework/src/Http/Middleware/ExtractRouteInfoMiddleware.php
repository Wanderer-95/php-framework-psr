<?php

namespace Wander\Framework\Http\Middleware;

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use Wander\Framework\Http\Exceptions\MethodNotAllowedException;
use Wander\Framework\Http\Exceptions\RouteNotFoundException;
use Wander\Framework\Http\Middleware\Contracts\MiddlewareInterface;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;
use function FastRoute\simpleDispatcher;

class ExtractRouteInfoMiddleware implements MiddlewareInterface
{
    public function __construct(
        private array $routes
    )
    {

    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $dispatcher = simpleDispatcher(function (RouteCollector $collector) {
            foreach ($this->routes as $route) {
                $collector->addRoute($route[0], $route[1], $route[2]);
            }
        });

        $routeInfo = $dispatcher->dispatch(
            $request->getMethod(),
            $request->getPath()
        );

        switch ($routeInfo[0]) {
            case Dispatcher::FOUND:
                $request->setRouteHandler($routeInfo[1][0]);
                $request->setRouteArgs($routeInfo[2]);
                $handler->injectMiddleware($routeInfo[1][1]);
                break;
            case Dispatcher::METHOD_NOT_ALLOWED:
                $supportedMethods = implode(', ', $routeInfo[1]);
                $e = new MethodNotAllowedException('Supported HTTP methods are: ' . $supportedMethods);
                $e->setStatusCode(405);
                throw $e;
            default:
                $e = new RouteNotFoundException('Route not found');
                $e->setStatusCode(404);
                throw $e;
        }

        return $handler->handle($request);
    }
}
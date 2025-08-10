<?php

namespace Wander\Framework\Http\Middleware;

use Psr\Container\ContainerInterface;
use Wander\Framework\Http\Middleware\Contracts\MiddlewareInterface;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;

class RequestHandler implements RequestHandlerInterface
{
    private array $middleware = [
        ExtractRouteInfoMiddleware::class,
        SessionStartMiddleware::class,
        RouteDispatcherMiddleware::class
    ];

    public function __construct(
        private ContainerInterface $container
    )
    {
    }

    public function handle(Request $request): Response
    {
        if (empty($this->middleware)) {
            return new Response('Server error!', 500);
        }

        $middleware = array_shift($this->middleware);

        /** @var MiddlewareInterface $middlewareClass */
        $middlewareClass = $this->container->get($middleware);

        return $middlewareClass->process($request, $this);
    }

    public function injectMiddleware(array $middleware): void
    {
        $this->middleware = array_merge($middleware, $this->middleware);
    }
}
<?php

namespace Wander\Framework\Http\Middleware;

use Wander\Framework\Http\Middleware\Contracts\MiddlewareInterface;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;
use Wander\Framework\Session\SessionInterface;

class SessionStartMiddleware implements MiddlewareInterface
{
    public function __construct(
        private SessionInterface $session
    )
    {
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $this->session->start();

        $request->setSession($this->session);

        return $handler->handle($request);
    }
}
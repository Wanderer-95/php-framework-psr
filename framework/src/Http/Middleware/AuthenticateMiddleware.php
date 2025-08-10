<?php

namespace Wander\Framework\Http\Middleware;

use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Http\Middleware\Contracts\MiddlewareInterface;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\RedirectResponse;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;
use Wander\Framework\Session\SessionInterface;

class AuthenticateMiddleware implements MiddlewareInterface
{
    public function __construct(
        private SessionAuthInterface $auth,
        private SessionInterface $session,
    )
    {

    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        session_start();

        if (! $this->auth->check()) {
            $this->session->setFlash('error', 'Вы не авторизованы!');
            return new RedirectResponse('/login');
        }

        return $handler->handle($request);
    }
}
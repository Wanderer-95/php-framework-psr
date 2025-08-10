<?php

namespace Wander\Framework\Http\Middleware\Contracts;

use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;

interface RequestHandlerInterface
{
    public function handle(Request $request): Response;

    public function injectMiddleware(array $middleware): void;
}
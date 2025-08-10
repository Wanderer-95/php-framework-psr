<?php

namespace Wander\Framework\Http\Middleware\Contracts;

use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;

interface MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response;
}
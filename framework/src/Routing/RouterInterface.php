<?php

namespace Wander\Framework\Routing;

use Psr\Container\ContainerInterface;
use Wander\Framework\Http\Request;

interface RouterInterface
{
    public function dispatch(Request $request, ContainerInterface $container): array;
}

<?php

namespace Wander\Framework\Controller;

use Psr\Container\ContainerInterface;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;

abstract class AbstractController
{
    private ContainerInterface $container;
    private Request $request;

    public function setContainer(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function setRequest(Request $request): void
    {
        $this->request = $request;
    }

    public function getContainer(): ContainerInterface
    {
        return $this->container;
    }

    public function render(string $view, array $parameters = [], ?Response $response = null): Response
    {
        $content = $this->container->get('twig')->render($view, $parameters);
        $response ??= new Response;

        $response->setContent($content);

        return $response;
    }

    public function getRequest(): Request
    {
        return $this->request;
    }
}

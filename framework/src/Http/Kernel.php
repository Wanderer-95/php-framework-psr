<?php

namespace Wander\Framework\Http;

use League\Container\Container;
use Psr\EventDispatcher\EventDispatcherInterface;
use Wander\Framework\Event\EventDispatcher;
use Wander\Framework\Http\Events\ResponseEvent;
use Wander\Framework\Http\Exceptions\HttpException;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;

class Kernel
{
    private string $appEnv;

    public function __construct(
        private readonly Container $container,
        private RequestHandlerInterface $requestHandler,
        private EventDispatcherInterface $eventDispatcher
    ) {
        $this->appEnv = $this->container->get('APP_DEBUG');
    }

    public function handle(Request $request): Response
    {
        try {
            $response = $this->requestHandler->handle($request);

        } catch (\Exception $e) {
            $response = $this->createExceptionResponse($e);
        }

        $this->eventDispatcher->dispatch(new ResponseEvent($request, $response));

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        unset($_SESSION['flash']);
    }

    /**
     * @throws \Exception
     */
    private function createExceptionResponse(\Exception $e): Response
    {
        if (in_array($this->appEnv, ['local', 'dev', 'testing'])) {
            throw $e;
        }

        if ($e instanceof HttpException) {
            return new Response($e->getMessage(), $e->getStatusCode());
        }

        return new Response('Server Error', 500);
    }
}

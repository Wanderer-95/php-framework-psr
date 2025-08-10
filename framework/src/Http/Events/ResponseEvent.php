<?php

namespace Wander\Framework\Http\Events;

use Wander\Framework\Event\Event;
use Wander\Framework\Http\Request;
use Wander\Framework\Http\Response;

class ResponseEvent extends Event
{
    public function __construct(
        private Request $request,
        private Response $response,
    )
    {

    }

    /**
     * @return Request
     */
    public function getRequest(): Request
    {
        return $this->request;
    }

    /**
     * @return Response
     */
    public function getResponse(): Response
    {
        return $this->response;
    }
}
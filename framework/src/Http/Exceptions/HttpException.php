<?php

namespace Wander\Framework\Http\Exceptions;

class HttpException extends \Exception
{
    private int $statusCode = 500;

    /**
     * @return mixed
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * @param  mixed  $code
     */
    public function setStatusCode(int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }
}

<?php

namespace Wander\Framework\Console\Contracts;

interface CommandInterface
{
    public function execute(array $parameters = []): int;
}

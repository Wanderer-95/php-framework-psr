<?php

namespace Wander\Framework\Console;

use Psr\Container\ContainerInterface;
use Wander\Framework\Console\Exceptions\ConsoleException;

class Application
{
    public function __construct(
        private ContainerInterface $container
    ) {}

    /**
     * @throws ConsoleException
     */
    public function run(): int
    {
        $argv = $_SERVER['argv'];
        $commandName = $argv[1] ?? null;

        if (is_null($commandName)) {
            throw new ConsoleException('Invalid command name!');
        }

        $command = $this->container->get("console:$commandName");

        $args = array_slice($argv, 2);

        $options = $this->parseOptions($args);

        $status = $command->execute($options);

        return $status;
    }

    private function parseOptions(array $args): array
    {
        $options = [];
        if (! empty($args)) {
            foreach ($args as $arg) {
                if (str_starts_with($arg, '--')) {
                    $option = substr($arg, 2);
                    $option = explode('=', $option);
                    $options[$option[0]] = $option[1] ?? true;
                }
            }
        }

        return $options;
    }
}

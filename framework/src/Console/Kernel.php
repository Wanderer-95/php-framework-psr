<?php

namespace Wander\Framework\Console;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Wander\Framework\Console\Contracts\CommandInterface;

class Kernel
{
    public function __construct(
        private ContainerInterface $container,
        private Application $application
    ) {}

    public function handle(): int
    {
        $this->registerCommands();

        $status = $this->application->run();

        return $status;
    }

    /**
     * @throws \ReflectionException
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    private function registerCommands(): void
    {
        $directoryIterator = new \DirectoryIterator(__DIR__.'/Commands');

        $namespace = $this->container->get('framework-commands-namespace');

        foreach ($directoryIterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $command = $namespace.pathinfo($file->getPathname(), PATHINFO_FILENAME);

            if (is_subclass_of($command, CommandInterface::class)) {
                $commandName = (new \ReflectionClass($command))->getProperty('name')->getDefaultValue();
                $this->container->add("console:$commandName", $command);
            }
        }
    }
}

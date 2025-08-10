<?php

use App\Services\UserService;
use Doctrine\DBAL\Connection;
use League\Container\Argument\Literal\ArrayArgument;
use League\Container\Argument\Literal\ObjectArgument;
use League\Container\Argument\Literal\StringArgument;
use League\Container\Container;
use League\Container\ReflectionContainer;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Dotenv\Dotenv;
use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Authentication\SessionAuthentication;
use Wander\Framework\Console\Application;
use Wander\Framework\Console\Commands\MigrateCommand;
use Wander\Framework\Console\Commands\MigrationCommand;
use Wander\Framework\Console\Kernel as ConsoleKernel;
use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Db\Connections\DbalConnection;
use Wander\Framework\Db\Factory\ConnectionFactory;
use Wander\Framework\Event\EventDispatcher;
use Wander\Framework\Http\Kernel;
use Wander\Framework\Http\Middleware\Contracts\RequestHandlerInterface;
use Wander\Framework\Http\Middleware\ExtractRouteInfoMiddleware;
use Wander\Framework\Http\Middleware\RequestHandler;
use Wander\Framework\Http\Middleware\RouteDispatcherMiddleware;
use Wander\Framework\Routing\Router;
use Wander\Framework\Routing\RouterInterface;
use Wander\Framework\Session\Session;
use Wander\Framework\Session\SessionInterface;
use Wander\Framework\Template\TwigFactory;



$dotenv = new Dotenv;
$dotenv->load(dirname(__DIR__) . '/.env');

$connectionParams = [
    'dbname' => 'project_db',
    'user' => 'root',
    'password' => 'root',
    'host' => 'db',
    'driver' => 'pdo_mysql',
];

$basePath = dirname(__DIR__);
$routes = require $basePath . '/routes/web.php';
$appDebug = $_ENV['APP_DEBUG'] ?? 'local';
$pathViews = $basePath . '/views';
$container = new Container;

$container->delegate(new ReflectionContainer(true));

$container->add('APP_DEBUG', new StringArgument($appDebug));

$container->add('base-path', new StringArgument($basePath));

$container->add('framework-commands-namespace', new StringArgument('Wander\\Framework\\Console\\Commands\\'));

$container->addShared(RouterInterface::class, Router::class);

$container->addShared(RequestHandlerInterface::class, RequestHandler::class)
    ->addArgument($container);

$container->add(RouteDispatcherMiddleware::class)
    ->addArguments([
        RouterInterface::class,
        $container
    ]);

$container->addShared(EventDispatcherInterface::class, EventDispatcher::class);

$container->addShared(Kernel::class)
    ->addArguments([
        $container,
        RequestHandlerInterface::class,
        EventDispatcherInterface::class
    ]);

$container->addShared(SessionInterface::class, Session::class);

$container->addShared(TwigFactory::class)
    ->addArguments([
        new StringArgument($pathViews),
        SessionInterface::class,
        SessionAuthInterface::class
    ]);

$container->addShared('twig', function () use ($container) {
    return $container->get(TwigFactory::class)->create();
});

$container->inflector(AbstractController::class)
    ->invokeMethod('setContainer', [new ObjectArgument($container)]);

$container->inflector(ConnectionFactory::class)
    ->invokeMethod('register', [new StringArgument('dbal'), new StringArgument(DbalConnection::class)]);

$container->addShared(Connection::class, function () use ($container, $connectionParams) {
    $dbal = $container->get(ConnectionFactory::class)->create('dbal', $connectionParams);

    return $dbal->getConnection();
});

$container->add(SessionAuthInterface::class, SessionAuthentication::class)
    ->addArgument(UserService::class)
    ->addArgument(SessionInterface::class);

$container->add(ExtractRouteInfoMiddleware::class)
    ->addArgument(new ArrayArgument($routes));

$container->add(Application::class)
    ->addArgument($container);

$container->addShared(ConsoleKernel::class)
    ->addArgument($container)
    ->addArgument(Application::class);

$container->add('console:migrate', MigrateCommand::class)
    ->addArgument($container->get(Connection::class))
    ->addArgument(new StringArgument($basePath . '/database/migrations/'));

$container->add('console:migration', MigrationCommand::class)
    ->addArgument($container->get(Connection::class))
    ->addArgument(new StringArgument($basePath . '/database/migrations/'));

return $container;

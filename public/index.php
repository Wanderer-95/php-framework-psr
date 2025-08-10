<?php

use Wander\Framework\Http\Kernel;
use Wander\Framework\Http\Request;

define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/vendor/autoload.php';

$container = require BASE_URL . '/config/services.php';

require_once BASE_URL . '/bootstrap/bootstrap.php';

$request = Request::createFromGlobals();

$kernel = $container->get(Kernel::class);

$response = $kernel->handle($request);

$response->send();

//$kernel->terminate($request, $response);
<?php

require ROOT_DIR . '/vendor/autoload.php';

use Uniengine\system\core\Profiler;
use Uniengine\system\core\Provider;
use Uniengine\system\core\Registry;
use Uniengine\system\core\Loader;
use Uniengine\system\core\Request;
use Uniengine\system\core\Response;
use Uniengine\system\core\Route;
use Uniengine\system\core\View;
use Uniengine\system\core\Session;
use Uniengine\system\core\Language;

Profiler::start();

View::init(
    ROOT_DIR . '/app/view',
    ROOT_DIR . '/storage/cache',
    'tpl'
);

$registry = new Registry();
$registry->set('load', new Loader($registry));
$registry->set('request', new Request());
$registry->set('response', new Response());
$registry->set('session', new Session());
$registry->set('language', new Language());

$route = new Route($registry, $registry->request);
$registry->set('route', $route);

Provider::boot();
Profiler::end();
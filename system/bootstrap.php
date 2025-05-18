<?php

require ROOT_DIR . '/vendor/autoload.php';

use Uniengine\system\core\ {
    Provider,
    Registry,
    Loader,
    Request,
    Response,
    Route,
    View,
    Session,
    Language
};


View::init(
    ROOT_DIR . '/app/view',
    ROOT_DIR . '/storage/views',
    'tpl'
);

$registry = Registry::getInstance();
$registry->set('load', new Loader($registry));
$registry->set('request', new Request());
$registry->set('response', new Response());
$registry->set('session', new Session());
$registry->set('language', new Language());

$route = new Route($registry, $registry->request);
$registry->set('route', $route);

Provider::boot();

echo PHP_EOL . '<!-- Total execution time: ' . number_format(microtime(true) - CMS_START, 6) . ' seconds -->';
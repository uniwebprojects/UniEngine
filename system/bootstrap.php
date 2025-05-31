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
    Language,
    Event,
    EventService,
    ExtensionLoader
};


$registry = Registry::getInstance();

$config = require_once ROOT_DIR . '/app/config.php';
$registry->set('app', $config);

View::init(
    ROOT_DIR . '/app/views/' . app('template'),
    ROOT_DIR . '/storage/views'
);

$registry->set('load', new Loader($registry));
$registry->set('response', new Response());
$registry->set('request', new Request($registry));
$registry->set('session', new Session());
$registry->set('language', new Language());

$route = new Route($registry, $registry->request, $registry->response);
$registry->set('route', $route);

Provider::boot();
Event::init(new EventService());

// $extensionLoader = new ExtensionLoader(ROOT_DIR . '/app/extensions/');
// $extensionLoader->loadAll();
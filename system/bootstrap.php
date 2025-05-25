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


View::init(
    ROOT_DIR . '/app/view',
    ROOT_DIR . '/storage/views'
);

$registry = Registry::getInstance();
$registry->set('load', new Loader($registry));
$registry->set('request', new Request());
$registry->set('response', new Response());
$registry->set('session', new Session());
$registry->set('language', new Language());

$route = new Route($registry, $registry->request, $registry->response);
$registry->set('route', $route);

Provider::boot();

$eventService = new EventService();
Event::init($eventService);

$extensionLoader = new ExtensionLoader(ROOT_DIR . '/app/extensions/');
$extensionLoader->loadAll();
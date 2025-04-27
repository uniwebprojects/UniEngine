<?php

use Uniengine\system\core\Registry;

if (!function_exists('session')) {
    function session(string $key = null): mixed
    {
        $registry = Registry::getInstance();
        $session = $registry->get('session');
        
        if ($key) {
            return $session->hasFlash($key);
        }
        
        return $session;
    }
}

if (!function_exists('lang')) {
    function lang(string $key, string $default = ''): mixed
    {
        $registry = Registry::getInstance();
        $language = $registry->get('language');
        
        return $language->get($key, $default);
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        $registry = Registry::getInstance();
        $route = $registry->get('route');
        
        return $route->url($name, $params);
    }
}

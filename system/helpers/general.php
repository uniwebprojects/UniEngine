<?php

use Uniengine\system\core\Registry;

if (!function_exists('session')) {
    function session(string $key = null)
    {
        $registry = Registry::getInstance();
        $session = $registry->session;

        if ($key === null) {
            return $session;
        }

        if ($session->hasFlash($key)) {
            return $session->getFlash($key);
        }

        return $session->get($key);
    }
}


if (!function_exists('lang')) {
    function lang(string $key, string $default = ''): mixed
    {
        $registry = Registry::getInstance();
        $language = $registry->language;
        
        return $language->get($key, $default);
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        $registry = Registry::getInstance();
        $route = $registry->route;
        
        return $route->url($name, $params);
    }
}

if (!function_exists('view')) {
    function view(string $name, array $params = []): string
    {
        $registry = Registry::getInstance();
        
        return $registry->load->view($name, $params);
    }
}

if (!function_exists('app')) {
    function app(string $key)
    {
        $registry = Registry::getInstance();
        $app = $registry->app;
        
        return $app[$key];
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = null)
    {
        $registry = Registry::getInstance();
        $session = $registry->session;
        
        return $session->old($key, $default);
    }
}

if (!function_exists('transurl')) {
	function transurl(string $lang = null, string $slug = null): ?string
	{
		return $lang;
	}
}
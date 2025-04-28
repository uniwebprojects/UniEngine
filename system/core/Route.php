<?php

namespace Uniengine\system\core;

class Route
{
    protected array $routes = [];
    protected array $validMethods = ['get','post','put','delete','patch'];
    protected Request $request;
    protected Registry $registry;

    protected array $regexPatterns = [
        '{id}' => '([0-9]+)',
        '{all}' => '([^.]+)/?',
        '{lang}' => '([a-z]{2})',
    ];

    public function __construct(Registry $registry, Request $request)
    {
        $this->registry = $registry;
        $this->request = $request;
    }


    public function __call(string $method, array $args)
    {
        $path = '/' . rtrim(ltrim($args[0], '/'), '/');
        $callback = $args[1];
        if (in_array($method, $this->validMethods)) {
            $this->routes[$method][$path]['callback'] = $callback;
        }
        return $this;
    }

    public function resolve()
    {
        $method = $this->request->getMethod();
        $path = $this->request->getPath();
        $callback = $this->matchRoute($method, $path);

        if ($callback) {
            return call_user_func($callback);
        }

        return $this->errorPage();
    }

    private function matchRoute($method, $path)
    {
        foreach ($this->routes[$method] as $route => $callback) {
            $regexPattern = $this->generateRegex($route);

            if (preg_match($regexPattern, $path, $matches)) {
                return function () use ($callback, $matches) {
                    $cb = $callback['callback'];
                    $params = array_slice($matches, 1);

                    if ($cb instanceof \Closure) {
                        return call_user_func_array($cb, $params);
                    }

                    if (is_array($cb) && is_string($cb[0])) {
                        $controller = new $cb[0]($this->registry);
                        return call_user_func_array([$controller, $cb[1]], $params);
                    }

                    return $this->errorPage();
                };
            }
        }
        return null;
    }

    private function generateRegex($route)
    {
        $regexPath = $route;

        foreach ($this->regexPatterns as $key => $pattern) {
            $regexPath = str_replace($key, $pattern, $regexPath);
        }

        return "#^" . $regexPath . "$#";
    }

    public function where($key, $pattern)
    {
        $this->regexPatterns["{{$key}}"] = "($pattern)";
        return $this;
    }

    public function name(string $name)
    {
        $method = $this->request->getMethod();

        $route = array_key_last($this->routes[$method]);
        $this->routes[$method][$route]['name'] = $name;
        return $this;
    }

    public function url(string $name, array $params = [])
    {
        $method = $this->request->getMethod();

        $route = array_key_first(array_filter($this->routes[$method], function ($route) use ($name) {
            return isset($route['name']) ? $route['name'] === $name : null;
        }));

        return BASE_URL . str_replace(array_map(fn($key) => "{{$key}}", array_keys($params)), array_values($params), $route);
    }

    public function has(string $name): bool
    {
        foreach ($this->routes as $methodRoutes) {
            foreach ($methodRoutes as $data) {
                if (isset($data['name']) && $data['name'] === $name) {
                    return true;
                }
            }
        }
        return false;
    }

    private function errorPage(int $code = 404)
    {
        $this->registry->response->setStatusCode($code);
        return View::render('errors.404');
    }
}

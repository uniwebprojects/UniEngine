<?php

namespace Uniengine\system\core;

class Route
{
    public array $routes = [];
    protected array $validMethods = ['get','post','put','patch','options','delete'];
    protected string $prefix = '';
    protected array $prefixStack = [''];
    protected ?\Closure $fallback = null;
    protected Request $request;
    protected Response $response;
    protected string $lastMethod = '';
    protected array $middlewares = [];
    protected array $middlewareStack = [];

    protected array $regexPatterns = [
        '{lang}' => '?(?:([a-z]{2}))?',
        // '{lang}' => '([a-z]{2})',
        '{id}'   => '([0-9]+)',
        '{all}'  => '([^.]+)/?',
    ];


    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;
        $this->response = $response;
    }


    public function resolve()
    {
        $method = $this->request->getMethod();
        $path = $this->request->getPath();

        $matched = $this->matchRoute($method, $path);

        if ($matched) {

            $middlewares = array_merge($this->middlewares, $matched['middlewares']);

            $callback = $matched['callback'];
            $params = $matched['params'];

            $next = function () use ($callback, $params) {
                if ($callback instanceof \Closure) {
                    return call_user_func_array($callback, $params);
                }

                if (is_array($callback) && is_string($callback[0])) {
                    $controllerName = $callback[0];
                    $methodName = $callback[1];

                    $controllerNameShort = (new \ReflectionClass($controllerName))->getShortName();
                    $eventName = "controller.{$controllerNameShort}.{$methodName}";

                    Event::dispatch("$eventName.before", $params);

                    $controller = new $controllerName();
                    $result = call_user_func_array([$controller, $methodName], $params);

                    Event::dispatch("$eventName.after", $params);

                    return $result;
                }

                return $this->errorPage();
            };

            foreach (array_reverse($middlewares) as $middlewareClass) {
                $instance = new $middlewareClass();
                $next = function () use ($instance, $next) {
                    return $instance->handle($this->request, $next);
                };
            }

            return $next();
        }

        if ($this->fallback) {
            $this->response->setStatusCode(404);
            $this->response->setOutput(call_user_func($this->fallback));
            return $this->response->output();
        }

        return $this->errorPage();
    }


    private function matchRoute($method, $path)
    {
        if (!isset($this->routes[$method])) {
            return null;
        }

        foreach ($this->routes[$method] as $route => $data) {
            $regexPattern = $this->generateRegex($route);
            if (preg_match($regexPattern, $path, $matches)) {
                return [
                    'callback' => $data['callback'],
                    'params' => array_slice($matches, 1),
                    'middlewares' => $data['middlewares'] ?? []
                ];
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
        $route = array_key_last($this->routes[$this->lastMethod]);
        $this->routes[$this->lastMethod][$route]['name'] = $name;
        return $this;
    }


    public function url(string $name, array $params = [])
    {
        $route = null;

        foreach ($this->routes as $routeMethods) {
            $route = array_key_first(array_filter($routeMethods, function ($route) use ($name) {
                return isset($route['name']) ? $route['name'] === $name : null;
            }));

            if ($route) {
                break;
            }
        }

        $route = str_replace(array_map(fn($key) => "{{$key}}", array_keys($params)), array_values($params), $route);

        $route = preg_replace('/\{[a-zA-Z0-9\-\_]+\}/', '', $route);
        $route = preg_replace('/\/+/', '/', $route);

        return BASE_URL . $route;
    }


    public function prefix(string $prefix)
    {
        $this->prefixStack[] = $this->prefix;
        $this->prefix .= trim($prefix, '/') . '/';
        return $this;
    }


    public function group(callable $callback, array $middlewares = [])
    {
        $this->middlewareStack[] = $this->middlewares;
        $this->middlewares = array_merge($this->middlewares, $middlewares);

        $callback($this);

        $this->middlewares = array_pop($this->middlewareStack);
        $this->prefix = array_pop($this->prefixStack) ?? '';

        return $this;
    }


    public function middleware($middleware)
    {
        $route = array_key_last($this->routes[$this->lastMethod]);
        if (!$route) return $this;

        if (!isset($this->routes[$this->lastMethod][$route]['middlewares'])) {
            $this->routes[$this->lastMethod][$route]['middlewares'] = [];
        }

        if (!is_array($middleware)) {
            $middleware = [$middleware];
        }

        $this->routes[$this->lastMethod][$route]['middlewares'] = array_merge(
            $this->routes[$this->lastMethod][$route]['middlewares'],
            $middleware
        );

        return $this;
    }


    public function withoutMiddleware()
    {
        $route = array_key_last($this->routes[$this->lastMethod]);
        if ($route) {
            $this->routes[$this->lastMethod][$route]['middlewares'] = [];
        }

        return $this;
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


    public function fallback(\Closure $callback)
    {
        $this->fallback = $callback;
        return $this;
    }


    private function errorPage(int $code = 404)
    {
        $this->response->setStatusCode($code);
        $this->response->setOutput(View::render('errors/404'));
        return $this->response->output();
    }


    public function __call(string $method, array $args)
    {
        return $this->addRoute($method, $args);
    }


    public function addRoute(string $method, array $args)
    {
        $this->lastMethod = '';
        $path = trim($args[0], '/');
        if ($this->prefix) {
            $path = trim($this->prefix, '/') . '/' . $path;
        }
        $path = '/' . trim($path, '/');

        $callback = $args[1];

        if (in_array($method, $this->validMethods)) {
            $this->routes[$method][$path] = [
                'callback' => $callback,
                'middlewares' => $this->middlewares,
            ];
            $this->lastMethod = $method;
        }

        return $this;
    }

}
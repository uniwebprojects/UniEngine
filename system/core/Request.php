<?php

namespace Uniengine\system\core;

class Request
{
    private array $get;
    private array $post;
    private array $server;
    private array $files;
    private array $queries = [];
    private Response $response;


    public function __construct(Response $response)
    {
        $this->get = $_GET ?? [];
        $this->post = $_POST ?? [];
        $this->server = $_SERVER ?? [];
        $this->files = $_FILES ?? [];
        $this->response = $response;
    }


    public function get(string $key = null, $default = null): mixed
    {
        if ($key) {
            return $this->get[$key] ?? $default;
        }
        return $this->get;
    }


    public function post(string $key = null, $default = null): mixed
    {
        if (strpos($this->server('CONTENT_TYPE'), 'application/json') !== false) {
            $post = json_decode(file_get_contents('php://input'), true);
        } else {
            $post = $this->post;
        }

        if ($key) {
            return $post[$key] ?? $default;
        }
        return $post;
    }


    public function server(string $key, $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }


    public function file(string $key): mixed
    {
        return $this->files[$key] ?? null;
    }


    private function sanitize(mixed $data): mixed
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }

        if (is_string($data)) {
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }

        return $data;
    }


    public function getMethod(): string
    {
        return strtolower($this->server('REQUEST_METHOD', 'get'));
    }


    public function getFullUrl(): string
    {
        return $this->server('HTTPS', 'http') . '://' . $this->server('HTTP_HOST', 'localhost') . $this->server('REQUEST_URI', '/');
    }


    public function getPath(): string
    {
        $fullUrl = $this->getFullUrl();
        $method = $this->getMethod();
        $parsed = parse_url($fullUrl);

        $path = $parsed['path'] ?? '/';
        $query = $parsed['query'] ?? '';

        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/');
        if ($basePath && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . trim($path, '/');
        $path = preg_replace('#/+#', '/', $path);

        if ($query) {
            parse_str($query, $this->queries);
        }

        return $path === '' ? '/' : $path;
    }


    public function query(string $query = null): mixed
    {
        if ($query) {
            return $this->queries[$query] ?? null;
        }
        
        return $this->queries;
    }


    public function validate(array $data, array $rules, array $messages = [], array $attributes = [])
    {
        $validator = Validator::getInstance();
        return $validator->validate($data, $rules, $messages, $attributes);
    }


    public function getHeader(string $name): ?string
    {
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            foreach ($headers as $key => $value) {
                if (strcasecmp($key, $name) === 0) {
                    return $value;
                }
            }
        }

        $headerName = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if (isset($_SERVER[$headerName])) {
            return $_SERVER[$headerName];
        }

        if ($name === 'Content-Type' && isset($_SERVER['CONTENT_TYPE'])) {
            return $_SERVER['CONTENT_TYPE'];
        }
        if ($name === 'Authorization') {
            if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
                return $_SERVER['HTTP_AUTHORIZATION'];
            }
            if (function_exists('apache_request_headers')) {
                $requestHeaders = apache_request_headers();
                if (isset($requestHeaders['Authorization'])) {
                    return $requestHeaders['Authorization'];
                }
            }
        }

        return null;
    }

}
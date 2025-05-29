<?php

namespace Uniengine\system\core;

class Request
{
    private static ?Request $instance = null;

    private array $get;
    private array $post;
    private array $server;
    private array $files;
    private array $queries = [];

    public function __construct()
    {
        $this->get = $_GET ?? [];
        $this->post = $_POST ?? [];
        $this->server = $_SERVER ?? [];
        $this->files = $_FILES ?? [];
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
        if ($key) {
            return $this->post[$key] ?? $default;
        }
        return $this->post;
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
        $url = $this->getFullUrl();
        $urlPath = parse_url($url, PHP_URL_PATH);

        if ($urlPath !== '/' && substr($urlPath, -1) === '/') {
            $newPath = rtrim($urlPath, '/');
            $queryString = $this->server('QUERY_STRING', '');
            if ($queryString) {
                $newPath .= '?' . $queryString;
            }

            header("Location: " . $newPath, 301);
            exit;
        }

        $url = trim(str_replace(BASE_URL, '', $url), '/');
        $queries = parse_url($url, PHP_URL_QUERY);
        $path = str_replace('?'.$queries, '', $url);

        if ($queries) {
            parse_str($queries, $this->queries);
        }

        return $path === '' ? '/' : '/' . $path;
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
}
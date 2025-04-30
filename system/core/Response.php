<?php

namespace Uniengine\system\core;

class Response
{
    protected int $statusCode = 200;
    protected array $headers = [];
    protected string $content = '';
    protected int $compressionLevel = 0;

    public function __construct()
    {
        $this->setHeader('Access-Control-Allow-Origin', '*');
        // $this->setHeader('Access-Control-Allow-Credentials', 'true');
        $this->setHeader('Access-Control-Max-Age', '1000');
        $this->setHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Origin, Cache-Control, Pragma, Authorization, Accept, Accept-Encoding');
        $this->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, OPTIONS, DELETE');

        // Dynamic content
        // $this->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate');
        // $this->setHeader('Pragma', 'no-cache');
        // $this->setHeader('Expires', '0');

        // Static content
        $this->setHeader('Cache-Control', 'public, max-age=3600');
        $this->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
    }

    public function setStatusCode(int $status): self
    {
        $this->statusCode = $status;
        http_response_code($status);
        return $this;
    }

    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        header("$name: $value", true);
        return $this;
    }

    public function setOutput(string $output): self
    {
        $this->content = $output;
        return $this;
    }

    public function setCompression(int $level): self
    {
        $this->compressionLevel = $level;
        return $this;
    }

    private function compress(string $data, int $level = 0): string
    {
        if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false)) {
            $encoding = 'gzip';
        }

        if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && (strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'x-gzip') !== false)) {
            $encoding = 'x-gzip';
        }

        if (!isset($encoding) || ($level < -1 || $level > 9)) {
            return $data;
        }

        if (!extension_loaded('zlib') || ini_get('zlib.output_compression')) {
            return $data;
        }

        if (headers_sent()) {
            return $data;
        }

        if (connection_status()) {
            return $data;
        }

        $this->setHeader('Content-Encoding', $encoding);
        return gzencode($data, $level);
    }

    public function output(): string
    {
        if (!headers_sent()) {
            foreach ($this->headers as $name => $value) {
                header("$name: $value", true);
            }

            header('Cache-Control: public, max-age=31536000');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        }

        $output = $this->compressionLevel ? $this->compress($this->content, $this->compressionLevel) : $this->content;

        return $output;
        exit;
    }

    public function redirect(string $url, int $status = 302): void
    {
        $this->setStatusCode($status);
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            header("Location: " . $url, true, $status);
        } else {
            header("Location: " . BASE_URL . $url, true, $status);
        }
        exit;
    }

    public function back(int $status = 302): void
    {
        $url = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($url, $status);
    }
}
<?php

namespace Uniengine\system\core;

class Response
{
    protected int $statusCode = 200;
    protected array $headers = [];
    protected string $content = '';
    protected int $compressionLevel = 0;
    protected bool $isCacheEnabled = true;

    public function __construct()
    {
        $this->setHeader('X-Content-Type-Options', 'nosniff'); 
        $this->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin'); 
        $this->setHeader('Permissions-Policy', 'interest-cohort=()'); 
        $this->setHeader('Access-Control-Allow-Origin', '*'); 
        $this->setHeader('Access-Control-Max-Age', '86400'); 
        $this->setHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Origin, Authorization, Accept, Accept-Encoding'); 
        $this->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, OPTIONS, DELETE'); 
        $this->setHeader('Vary', 'Accept-Encoding'); 
        $this->setHeader('Cache-Control', 'public, max-age=31536000'); 
        $this->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT'); 
        $this->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload'); 
    }

    public function setStatusCode(int $status): self
    {
        $this->statusCode = $status;
        return $this;
    }

    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function setOutput(string $output): self
    {
        $this->content = $output;
        return $this;
    }

    public function setCompression(int $level): self
    {
        $this->compressionLevel = max(0, min(9, $level));
        return $this;
    }

    public function enableCache(bool $enable = true): self
    {
        $this->isCacheEnabled = $enable;
        return $this;
    }

    protected function shouldCompress(): bool
    {
        if (
            $this->compressionLevel <= 0 ||
            !extension_loaded('zlib') ||
            ini_get('zlib.output_compression') ||
            headers_sent() ||
            connection_status() !== CONNECTION_NORMAL
        ) {
            return false;
        }

        return isset($_SERVER['HTTP_ACCEPT_ENCODING']) &&
               str_contains($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip');
    }

    public function output()
    {
        if (!headers_sent()) {
            http_response_code($this->statusCode);

            foreach ($this->headers as $name => $value) {
                if (strtolower($name) === 'content-encoding') {
                    continue;
                }
                header("$name: $value", true);
            }

            if ($this->shouldCompress()) {
                header('Content-Encoding: gzip');
            }

            if ($this->isCacheEnabled) {
                header('Cache-Control: public, max-age=31536000');
                header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
            } else {
                header('Cache-Control: no-store, no-cache, must-revalidate');
                header('Pragma: no-cache');
                header('Expires: 0');
            }
        }

        if (ob_get_length() > 0) {
            ob_clean();
        }

        if ($this->shouldCompress()) {
            return gzencode($this->content, $this->compressionLevel);
        } else {
            return $this->content;
        }
    }

    public function redirect(string $url, int $status = 302): void
    {
        $this->setStatusCode($status);
        if (!headers_sent()) {
            header("Location: " . (filter_var($url, FILTER_VALIDATE_URL) ? $url : BASE_URL . $url), true, $status);
        }
        exit;
    }

    public function back(string $section = null, int $status = 302): void
    {
        $url = $_SERVER['HTTP_REFERER'] ?? '/';

        if ($section !== null) {
            $url .= '#' . $section;
        }

        $this->redirect($url, $status);
    }

    public function errorPage(int $code = 404)
    {
        $this->setStatusCode($code);
        $this->setOutput(View::render('errors/404'));
        return $this->output();
    }
}

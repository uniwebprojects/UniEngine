<?php

namespace Uniengine\system\core;

class Session
{
    protected int $timeout = 1800;
    protected bool $secure = true;
    protected string $sameSite = 'Strict';
    private const FLASH_KEY = 'flash_messages';

    public function __construct()
    {
        $this->start();
        $this->checkSecurity();
        $this->checkTimeout();
        $this->handleFlashMessages();
    }

    protected static function start(): void
    {
        if(session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'] ?? '',
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    protected function checkSecurity(): void
    {
        if (!isset($_SESSION['_ip'])) {
            $_SESSION['_ip'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        }

        if (!isset($_SESSION['_ua'])) {
            $_SESSION['_ua'] = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        }

        if ($_SESSION['_ip'] !== ($_SERVER['REMOTE_ADDR'] ?? 'unknown') ||
            $_SESSION['_ua'] !== ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown')) {
            $this->destroy();
        }
    }

    protected function checkTimeout(): void
    {
        $now = time();
        if (isset($_SESSION['_last_activity']) && ($now - $_SESSION['_last_activity']) > $this->timeout) {
            $this->destroy();
        }
        $_SESSION['_last_activity'] = $now;
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['_regenerated_at'] = time();
    }

    public function setFlash(string $key, $message): void
    {
        $_SESSION[self::FLASH_KEY][$key] = [
            'message' => $message,
            'remove' => false
        ];
    }

    public function getFlash(string $key, string $action = 'unset')
    {
        $message = $_SESSION[self::FLASH_KEY][$key]['message'] ?? false;

        if ($message && $action == 'unset') {
            $this->removeFlash($key);
        }

        return $message;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION[self::FLASH_KEY][$key]['message']);
    }

    private function removeFlash(string $key): void
    {
        unset($_SESSION[self::FLASH_KEY][$key]);
    }

    private function handleFlashMessages(): void
    {
        if (!isset($_SESSION[self::FLASH_KEY])) {
            return;
        }

        foreach ($_SESSION[self::FLASH_KEY] as $key => $flashMessage) {
            if ($flashMessage['remove']) {
                $this->removeFlash($key);
            }
        }
    }

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key)
    {
        return $_SESSION[$key] ?? false;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]['message']);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function old(string $key, $default = null)
    {
        $oldInput = $this->getFlash('old_input');

        return $oldInput[$key] ?? $default;
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }

    public function __destruct()
    {
        $this->handleFlashMessages();
    }
}
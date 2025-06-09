<?php

namespace Uniengine\system\core\Session\Drivers;

use Uniengine\system\core\Contracts\SessionInterface;

class NativeSessionDriver implements SessionInterface
{
    protected int $timeout = 1800;
    protected static bool $started = false;
    private const FLASH_KEY = 'flash_messages';

    public function __construct()
    {
        $this->start();
        $this->checkSecurity();
        $this->checkTimeout();
        $this->handleFlashMessages();
    }

    public function start(): void
    {
        if (!self::$started && session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'] ?? '',
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
            self::$started = true;
        }
    }

    protected function checkSecurity(): void
    {
        $_SESSION['_ip'] ??= $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $_SESSION['_ua'] ??= $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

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

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key)
    {
        return $_SESSION[$key] ?? null;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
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

    public function setFlash(string $key, $message): void
    {
        $_SESSION[self::FLASH_KEY][$key] = ['message' => $message, 'remove' => false];
    }

    public function getFlash(string $key, string $action = 'unset')
    {
        $message = $_SESSION[self::FLASH_KEY][$key]['message'] ?? null;
        if ($message && $action === 'unset') {
            $this->removeFlash($key);
        }
        return $message;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION[self::FLASH_KEY][$key]['message']);
    }

    public function old(string $key, $default = null)
    {
        $oldInput = $_SESSION[self::FLASH_KEY]['old_input']['message'] ?? [];
        return $oldInput[$key] ?? $default;
    }

    private function removeFlash(string $key): void
    {
        unset($_SESSION[self::FLASH_KEY][$key]);
    }

    private function handleFlashMessages(): void
    {
        if (!isset($_SESSION[self::FLASH_KEY])) return;

        foreach ($_SESSION[self::FLASH_KEY] as $key => $flash) {
            if ($flash['remove']) {
                $this->removeFlash($key);
            } else {
                $_SESSION[self::FLASH_KEY][$key]['remove'] = true;
            }
        }
    }

    public function __destruct()
    {
        $this->handleFlashMessages();
    }
}

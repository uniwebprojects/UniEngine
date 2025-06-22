<?php

namespace Uniengine\system\core\Session;


class Session
{
    protected int $timeout = 1800;
    protected bool $secure = false;
    protected string $sameSite = 'Lax';

    private const FLASH_KEY = '_flash';
    private const FLASH_NEXT_KEY = '_flash_next';

    public function __construct()
    {
        $this->start();
        $this->checkSecurity();
        $this->checkTimeout();
        $this->prepareFlashMessages();
    }

    protected function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'] ?? '',
                'secure' => $this->secure,
                'httponly' => true,
                'samesite' => $this->sameSite,
            ]);
            session_start();
        }
    }

    protected function checkSecurity(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

        if (!isset($_SESSION['_ip'])) {
            $_SESSION['_ip'] = $ip;
        }

        if (!isset($_SESSION['_ua'])) {
            $_SESSION['_ua'] = $ua;
        }

        if ($_SESSION['_ip'] !== $ip || $_SESSION['_ua'] !== $ua) {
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

    protected function prepareFlashMessages(): void
    {
        $_SESSION[self::FLASH_KEY] = $_SESSION[self::FLASH_NEXT_KEY] ?? [];
        unset($_SESSION[self::FLASH_NEXT_KEY]);
    }

    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function setFlash(string $key, $value): void
    {
        $_SESSION[self::FLASH_NEXT_KEY][$key] = $value;
    }

    public function getFlash(string $key, bool $keep = false)
    {
        $value = $_SESSION[self::FLASH_KEY][$key] ?? null;

        if (!$keep) {
            unset($_SESSION[self::FLASH_KEY][$key]);
        }

        return $value;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION[self::FLASH_KEY][$key]);
    }

    public function old(string $key, $default = null)
    {
        return $_SESSION[self::FLASH_KEY]['old_input'][$key] ?? $default;
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['_regenerated_at'] = time();
    }

    public function destroy(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public function __destruct()
    {
        unset($_SESSION[self::FLASH_KEY]);
    }
}

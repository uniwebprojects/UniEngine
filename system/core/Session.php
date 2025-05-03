<?php

namespace Uniengine\system\core;

class Session
{
    private const FLASH_KEY = 'flash_messages';

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->handleFlashMessages();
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

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
    }

    public function __destruct()
    {
        $this->handleFlashMessages();
    }
}
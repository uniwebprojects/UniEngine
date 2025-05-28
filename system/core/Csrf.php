<?php

namespace Uniengine\system\core;

class Csrf
{
    public const TOKEN_KEY = 'csrf_token';

    public static function generate(): string
    {
        if (!isset($_SESSION[self::TOKEN_KEY])) {
            $_SESSION[self::TOKEN_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::TOKEN_KEY];
    }

    public static function getToken(): ?string
    {
        return $_SESSION[self::TOKEN_KEY] ?? null;
    }

    public static function validate(?string $token): bool
    {
        if (!$token || !isset($_SESSION[self::TOKEN_KEY])) {
            return false;
        }
        $isValid = hash_equals($_SESSION[self::TOKEN_KEY], $token);
        if ($isValid) {
            unset($_SESSION[self::TOKEN_KEY]);
        }
        return $isValid;
    }
}

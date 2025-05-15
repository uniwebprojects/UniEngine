<?php

namespace Uniengine\system\core;

use Uniengine\system\core\Traits\Singleton;

class Validator
{
    use Singleton;

    protected array $data = [];
    protected array $rules = [];
    protected array $errors = [];
    protected array $messages = [];

    public function validate(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;

        foreach ($this->rules as $field => $ruleset) {
            $value = $this->data[$field] ?? null;
            foreach (explode('|', $ruleset) as $rule) {
                $parsed = $this->parseRule($rule);
                $method = 'validate' . ucfirst($parsed['name']);

                if ($parsed['name'] === 'nullable' && ($value === null || trim($value) === '')) {
                    continue 2;
                }

                if (method_exists($this, $method) && !$this->$method($field, $value, $parsed['params'])) {
                    $this->addError($field, $parsed['name'], $parsed['params']);
                }
            }
        }

        return $this;
    }


    protected function parseRule(string $rule): array
    {
        if (str_starts_with($rule, 'regex:')) {
            return ['name' => 'regex', 'params' => [substr($rule, 6)]];
        }

        $parts = explode(':', $rule, 2);
        return ['name' => $parts[0], 'params' => isset($parts[1]) ? explode(',', $parts[1]) : []];
    }


    protected function addError(string $field, string $rule, array $params = []): void
    {
        $key = "$field.$rule";
        $message = $this->messages[$key] ?? $this->defaultMessage($field, $rule, $params);
        $this->errors[$field][] = $this->replacePlaceholders($message, $params);
    }


    // protected function replacePlaceholders(string $message, array $params): string
    // {
    //     $replacements = [
    //         ':min' => $params[0] ?? '',
    //         ':max' => $params[0] ?? '',
    //         ':value' => $params[0] ?? '',
    //     ];

    //     foreach ($replacements as $placeholder => $replacement) {
    //         $message = str_replace($placeholder, $replacement, $message);
    //     }

    //     return $message;
    // }


    protected function replacePlaceholders(string $message, array $params): string
    {
        foreach ($params as $index => $param) {
            $message = str_replace(":param{$index}", $param, $message);
        }
        return $message;
    }


    protected function defaultMessage(string $field, string $rule, array $params): string
    {
        $field = ucfirst($field);
        return match ($rule) {
            'required'   => "$field sahəsi tələb olunur!",
            'email'      => "$field düzgün e-poçt olmalıdır!",
            'min'        => "$field minimum {$params[0]} simvol olmalıdır!",
            'max'        => "$field maksimum {$params[0]} simvol ola bilər!",
            'confirmed'  => "$field təsdiqi uyğun gəlmir!",
            'same'       => "$field ilə {$params[0]} eyni olmalıdır!",
            'regex'      => "$field formatı düzgün deyil!",
            default      => "$field üçün doğrulama xətası!",
        };
    }


    public function fails(): bool
    {
        return !empty($this->errors);
    }


    public function errors(): array
    {
        return $this->errors;
    }


    protected function validateRequired($field, $value, $params): bool
    {
        return !is_null($value) && trim($value) !== '';
    }


    protected function validateEmail($field, $value, $params): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }


    protected function validateMin($field, $value, $params): bool
    {
        return strlen($value) >= (int) $params[0];
    }


    protected function validateMax($field, $value, $params): bool
    {
        return strlen($value) <= (int) $params[0];
    }


    protected function validateConfirmed($field, $value, $params): bool
    {
        return $value === ($this->data[$field . '_confirmation'] ?? null);
    }


    protected function validateSame($field, $value, $params): bool
    {
        return $value === ($this->data[$params[0]] ?? null);
    }


    protected function validateRegex($field, $value, $params): bool
    {
        return preg_match($params[0], $value) === 1;
    }


    protected function validateNullable($field, $value, $params): bool
    {
        return true;
    }
}

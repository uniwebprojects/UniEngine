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
    protected ?array $defaultMessages = null;
    protected array $attributes = [];
    protected string $locale = 'en';


    public function validate(array $data, array $rules, array $messages = [], array $attributes = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
        $this->attributes = $attributes;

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
        $this->errors[$field][] = $this->replacePlaceholders($message, $field, $rule, $params);
    }


    protected function replacePlaceholders(string $message, string $field, string $rule, array $params): string
    {
        $attribute = $this->attributes[$field] ?? ucfirst($field);
        $message = str_replace(':attribute', $attribute, $message);

        $paramNamesMap = [
            'min'       => ['min'],
            'max'       => ['max'],
            'between'   => ['min', 'max'],
            'same'      => ['other'],
            'regex'     => ['pattern'],
            'confirmed' => [],
        ];

        $paramNames = $paramNamesMap[$rule] ?? [];

        foreach ($paramNames as $index => $paramName) {
            if (isset($params[$index])) {
                $message = str_replace(":$paramName", $params[$index], $message);
            }
        }

        return $message;
    }


    protected function defaultMessage(string $field, string $rule, array $params): string
    {
        $messages = $this->loadMessages();

        return $messages[$rule] ?? $messages['default'] ?? ':attribute üçün doğrulama xətası!';
    }

    protected function loadMessages(): array
    {
        if ($this->defaultMessages !== null) {
            return $this->defaultMessages;
        }

        $path = ROOT_DIR . '/app/languages/' . $this->locale . '/validation.php';

        if (file_exists($path)) {
            $messages = include $path;

            if (isset($messages['attributes']) && is_array($messages['attributes'])) {
                $this->attributes = $messages['attributes'];
                unset($messages['attributes']);
            }

            $this->defaultMessages = $messages;
            return $messages;
        }

        return [];
    }



    public function fails(): bool
    {
        return !empty($this->errors);
    }


    public function errors(): array
    {
        return $this->errors;
    }


    public function setLocale(string $locale): static
    {
        $this->locale = $locale;
        $this->defaultMessages = null;
        return $this;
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

    protected function validateBetween($field, $value, $params): bool
    {
        $length = strlen($value);
        return $length >= (int)$params[0] && $length <= (int)$params[1];
    }
}

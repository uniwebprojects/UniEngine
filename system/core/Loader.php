<?php

namespace Uniengine\system\core;

class Loader
{
    protected Registry $registry;

    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
    }

    public function model(string $route): void
    {
        $class = 'Uniengine\\app\\model\\' . ucfirst($route);
        $this->registry->set('model_' . $route, new $class($this->registry));
    }

    public function view(string $template, array $data = []): string
    {
        return View::render($template, $data);
    }

    public function language(string $path): array
    {
        return Language::load($path);
    }
}
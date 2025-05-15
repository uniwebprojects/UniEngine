<?php

namespace Uniengine\system\core;

class Loader
{
    public function view(string $template, array $data = []): string
    {
        return View::render($template, $data);
    }

    public function language(string $path): array
    {
        return Language::load($path);
    }
}

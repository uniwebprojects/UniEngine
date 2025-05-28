<?php

namespace Uniengine\system\core;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;
use Twig\TwigFunction;
use Twig\Extension\DebugExtension;

class View
{
    protected static Environment $twig;

    public static function init(string $templatePath, string $cachePath): void
    {
        $loader = new FilesystemLoader($templatePath);

        self::$twig = new Environment($loader, [
            'cache' => $cachePath,
            'debug' => true,
            'auto_reload' => true,
        ]);

        self::$twig->addExtension(new DebugExtension());
    }

    public static function addDirective(string $name, callable $callback, array $isSafe = []): void
    {
        self::$twig->addFunction(new TwigFunction($name, $callback, $isSafe));
    }

    public static function addGlobal(string $name, $callback): void
    {
        if (is_callable($callback)) {
            $callback = $callback();
        }

        self::$twig->addGlobal($name, $callback);
    }

    public static function render(string $template, array $data = []): string
    {
        return self::$twig->render(str_replace('.','/',$template) . '.tpl', $data);
    }
}

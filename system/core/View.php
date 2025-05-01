<?php

namespace Uniengine\system\core;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Factory;
use Illuminate\View\Compilers\BladeCompiler;

class View
{
    protected static ?Factory $factory = null;

    public static function init(string $viewsPath, string $cachePath, string $extension = 'tpl'): void
    {
        if (self::$factory === null) {
            $filesystem = new Filesystem;
            $eventDispatcher = new Dispatcher(new Container);

            $bladeCompiler = new BladeCompiler($filesystem, $cachePath);

            $bladeCompiler->directive('csrf', function () {
                return '<input type="hidden" name="csrf_token" value="' . bin2hex(random_bytes(32)) . '">';
            });


            $resolver = new EngineResolver;
            $resolver->register('blade', fn () => new CompilerEngine($bladeCompiler));

            $finder = new FileViewFinder($filesystem, [$viewsPath]);
            $finder->addExtension($extension);

            self::$factory = new Factory($resolver, $finder, $eventDispatcher);
            self::$factory->addExtension($extension, 'blade');
        }
    }

    public static function render(string $view, array $data = []): string
    {
        return self::$factory->make($view, $data)->render();
    }

    public static function getFactory(): Factory
    {
        return self::$factory;
    }
}

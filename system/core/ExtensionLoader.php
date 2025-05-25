<?php

namespace Uniengine\system\core;

class ExtensionLoader
{
    protected string $path;
    protected array $loadedExtensions = [];

    public function __construct(string $path)
    {
        $this->path = rtrim($path, '/') . '/';
    }

    public function loadAll(): void
    {
        foreach (scandir($this->path) as $folder) {
            if ($folder === '.' || $folder === '..') continue;

            $className = "Uniengine\\app\\extensions\\$folder\\Extension";

            if (class_exists($className)) {
                $extension = new $className();
                if (method_exists($extension, 'registerListeners')) {
                    $extension->registerListeners();
                }
                $this->loadedExtensions[] = $extension;
            }
        }
    }
}

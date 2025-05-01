<?php

namespace Uniengine\system\core;

class Profiler
{
    private static float $start;

    public static function start(): void
    {
        self::$start = microtime(true);
    }

    public static function end(): void
    {
        $end = microtime(true);
        $duration = number_format($end - self::$start, 6);
        echo PHP_EOL . "<!-- Total execution time: {$duration} seconds -->";
    }
}

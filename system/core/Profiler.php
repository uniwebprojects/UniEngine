<?php

namespace Uniengine\system\core;

class Profiler
{
    private static float $start;

    public static function start(): void
    {
        self::$start = microtime(true);
    }

    public static function end(): string
    {
        $end = microtime(true);
        $duration = number_format($end - self::$start, 6);
        // return PHP_EOL . "<!-- Total execution time: {$duration} seconds -->";
        return PHP_EOL . '<div style="position:absolute;bottom:0;left:0;padding:5px 10px">Total execution time: '.$duration.' seconds</div>';
    }
}

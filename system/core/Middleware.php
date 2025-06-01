<?php

namespace Uniengine\system\core;

interface Middleware
{
    public function handle(Request $request, callable $next): mixed;
}

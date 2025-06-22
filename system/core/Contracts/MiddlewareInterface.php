<?php

namespace Uniengine\system\core\Contracts;

use Uniengine\system\core\Request;

interface MiddlewareInterface
{
    public function handle(Request $request, callable $next);
}

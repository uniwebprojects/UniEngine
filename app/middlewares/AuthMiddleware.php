<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Middleware;
use Uniengine\system\core\Request;

class AuthMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): mixed
    {
        if ($request->getMethod() == 'get') {
            return 'middleware run!';
        }
        return $next();
    }
}

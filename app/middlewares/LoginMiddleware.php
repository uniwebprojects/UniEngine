<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Middleware;
use Uniengine\system\core\Request;

class LoginMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): mixed
    {
        if ($request->getMethod() == 'get') {
            return 'login middleware!';
        }
        return $next();
    }
}

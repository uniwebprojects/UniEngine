<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Contracts\MiddlewareInterface;
use Uniengine\system\core\Request;
use Uniengine\system\core\Registry;

class AuthMiddleware implements MiddlewareInterface
{
    protected Registry $registry;

    public function __construct()
    {
        $this->registry = Registry::getInstance();
    }

    public function handle(Request $request, callable $next)
    {
        if (!$this->registry->session->has('admin')) {
            return $this->registry->response->redirect('/' . trim(app('admin_path'), '/') . '/login');
        }

        return $next($request);
    }
}

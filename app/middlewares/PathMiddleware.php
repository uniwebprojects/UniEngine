<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Middleware;
use Uniengine\system\core\Request;
use Uniengine\system\core\Registry;

class PathMiddleware implements Middleware
{
    protected Registry $registry;

    public function __construct()
    {
        $this->registry = Registry::getInstance();
        $this->response = $this->registry->response;
    }

    public function handle(Request $request, callable $next)
    {
        $original = $request->server('REQUEST_URI');
        $path = $this->pathNormalizer($request);

        $firstSegment = explode('/', trim($path, '/'))[0];

        if (!$firstSegment || strlen($firstSegment) > 2) {
            $path = '/' . app('default_lang') . $path;
        }

        if (!in_array($firstSegment, app('site_langs'))) {
            return $this->response->errorPage();
        }

        if ($original !== $path) {
            return $this->response->redirect($path, 308);
        }

        return $next($request);
    }

    public function pathNormalizer(Request $request)
    {
        $path = $request->getPath();
        $query = $request->query();

        if (!empty($query)) {
            $queryString = http_build_query($query);
            $path .= '?' . $queryString;
        }

        return $path;
    }

}

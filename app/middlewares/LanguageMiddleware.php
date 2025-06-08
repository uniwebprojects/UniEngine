<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Middleware;
use Uniengine\system\core\Request;
use Uniengine\system\core\Registry;

class LanguageMiddleware implements Middleware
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
        echo $original;exit;
        $path = $this->pathNormalizer($request);
        $firstSegment = explode('/', $path)[1];

        if (!$firstSegment) {
            return $this->response->redirect('/' . app('default_lang') . $request->getPath(), 301);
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

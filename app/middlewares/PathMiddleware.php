<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Contracts\MiddlewareInterface;
use Uniengine\system\core\Request;
use Uniengine\system\core\Registry;

class PathMiddleware implements MiddlewareInterface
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

        $excludedPaths = ['/admin', '/api'];

        foreach ($excludedPaths as $excluded) {
            if (str_starts_with(strtolower($original), $excluded)) {
                if ($original !== $path) {
                    return $this->response->redirect($path, 308);
                }
                return $next($request);
            }
        }

        $firstSegment = explode('/', trim($path, '/'))[0];
        if (!$firstSegment || strlen($firstSegment) !== 2) {
            $path = '/' . app('default_lang') . $path;
        }

        if ($original !== $path) {
            return $this->response->redirect($path, 308);
        }

        if (!in_array($firstSegment, app('site_langs'))) {
            return $this->response->errorPage();
        }

        return $next($request);
    }

    public function pathNormalizer(Request $request)
    {
        $path = strtolower($request->getPath());
        $query = $request->query();

        if (!empty($query)) {
            $queryString = http_build_query($query);
            $path .= '?' . $queryString;
        }

        return $path;
    }

}

<?php

namespace Uniengine\app\middlewares;

use Uniengine\system\core\Middleware;
use Uniengine\system\core\Request;
use Uniengine\system\core\Response;

class JwtAuthMiddleware implements Middleware
{
    public function handle(Request $request, callable $next)
    {
        $authHeader = $request->getHeader('Authorization');

        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $token = $matches[1];

        if ($token !== 'benimtokensupersecret') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
            exit;
        }

        return $next();
    }
}

<?php

define('CMS_START', microtime(true));

require_once __DIR__ . '/../system/config/config.php';

try {
	require_once ROOT_DIR . '/system/bootstrap.php';
	require_once ROOT_DIR . '/routes/web.php';

	$response = $route->resolve();
	echo $response;
} catch (Throwable $e) {
	require_once ROOT_DIR . '/system/core/ErrorHandler.php';
	\System\Core\ErrorHandler::handle($e);
}

// echo '<!-- Executed: ' . number_format(microtime(true) - CMS_START, 6, '.', '') . ' seconds -->';

<?php

define('CMS_START', microtime(true));

require_once __DIR__  . '/../system/config/config.php';
require_once ROOT_DIR . '/system/bootstrap.php';
require_once ROOT_DIR . '/routes/web.php';

echo $route->resolve();
echo '<!-- Executed: ' . number_format(microtime(true) - CMS_START, 6, '.', '') . ' seconds -->';
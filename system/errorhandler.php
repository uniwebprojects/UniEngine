<?php

if (defined('DEBUG_MODE') && DEBUG_MODE == false) {
    ini_set('display_errors', 'Off');
    ini_set('log_errors', 'On');
    error_reporting(E_ALL);

    set_error_handler(function($errno, $errstr, $errfile, $errline) {
        http_response_code(500);
        exit;
    });

    set_exception_handler(function($exception) {
        http_response_code(500);
        exit;
    });
}
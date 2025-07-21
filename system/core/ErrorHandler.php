<?php

namespace System\Core;

class ErrorHandler
{
	public static function handle(\Throwable $e): void
	{
		if (defined('DEBUG_MODE') && DEBUG_MODE) {
			http_response_code(500);
			echo "<pre>";
			echo "Uncaught Exception: " . get_class($e) . "\n";
			echo "Message: " . $e->getMessage() . "\n";
			echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
			echo "Stack trace:\n" . $e->getTraceAsString();
			echo "</pre>";
		} else {
			// self::logError($e);
			http_response_code(500);
			if (file_exists(ROOT_DIR . '/public/500.html')) {
				echo file_get_contents(ROOT_DIR . '/public/500.html');
			} else {
				echo '500 Internal Server Error!';
			}
		}
	}

	private static function logError(\Throwable $e): void
	{
		$logDir = ROOT_DIR . '/storage/logs';
		if (!is_dir($logDir)) {
			mkdir($logDir, 0755, true);
		}
		$logFile = $logDir . '/error_' . date('Y-m-d') . '.log';
		$message = "[" . date('Y-m-d H:i:s') . "] ";
		$message .= get_class($e) . ": " . $e->getMessage() . " in ";
		$message .= $e->getFile() . ":" . $e->getLine() . "\n";
		$message .= $e->getTraceAsString() . "\n\n";
		file_put_contents($logFile, $message, FILE_APPEND);
	}
}

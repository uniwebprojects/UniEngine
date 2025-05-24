<?php

namespace Uniengine\system\core;

use Uniengine\system\core\View;

class Provider
{
	public static function boot()
	{

		View::addDirective('route', function(string $name, array $params = []) {
			return route($name, $params);
		});

		View::addDirective('session', function(?string $key = null) {
			return session($key);
		});

		View::addDirective('lang', function(string $key, string $default = '') {
			return lang($key, $default);
		});

		View::addDirective('view', function(string $name, array $params = []) {
			return view($name, $params);
		});

		View::addDirective('csrf', function() {
			return '<input type="hidden" name="csrf_token" value="' . bin2hex(random_bytes(32)) . '">';
		}, ['is_safe' => ['html']]);

	}
}
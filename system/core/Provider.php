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

		View::addDirective('app', function(string $key) {
			return app($key);
		});

		View::addDirective('old', function(string $key, $default = null) {
			return old($key, $default);
		});

		View::addDirective('transurl', function(string $lang = null, string $slug = null) {
			return transurl($lang, $slug);
		});

		// View::addDirective('csrf', function() {
		// 	$token = Csrf::generate();
		// 	return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
		// }, ['is_safe' => ['html']]);

		View::addGlobal('session', session());

		if (!session()->has('lang')) {
			session()->set('lang', app('default_lang'));
		}

	}
}
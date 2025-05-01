<?php

namespace Uniengine\system\core;

class Provider
{
	public static function boot()
	{
		View::addDirective('csrf', function () {
			return '<input type="hidden" name="csrf_token" value="' . bin2hex(random_bytes(32)) . '">';
		});
	}
}
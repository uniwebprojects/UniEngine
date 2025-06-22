<?php

namespace Uniengine\app\extensions\register;

use Uniengine\system\core\Event\Event;

class Extension
{
    public function register()
    {
		Event::listen('before:user.registered', function($username) {
		    if (strtolower($username) === 'admin') {
		        throw new \Exception("Kullanıcı adı 'admin' olarak kullanılamaz!");
		    }
		});
    }
}

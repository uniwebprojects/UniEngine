<?php

namespace Uniengine\app\extensions\register;

use Uniengine\system\core\Event;

class Extension
{
    public function registerListeners(): void
    {
        Event::listen('before:user.registered', function($user) {
            $file = fopen("test.txt","a");
            fwrite($file,"User Registered before!");
            fclose($file);
        });

        Event::listen('user.registered', function($user) {
            $file = fopen("test.txt","a");
            fwrite($file,"User Registered!");
            fclose($file);
        });

        Event::listen('after:user.registered', function($user) {
            $file = fopen("test.txt","a");
            fwrite($file,"User Registered after!");
            fclose($file);
        });
    }
}

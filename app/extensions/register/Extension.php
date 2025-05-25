<?php

namespace Uniengine\app\extensions\register;

use Uniengine\system\core\Event;

class Extension
{
    public function registerListeners()
    {

        Event::listen('controller.CategoryController.index.before', function ($params) {
            $file = fopen("test.txt","a");
            fwrite($file,'Before : ' . json_encode($params));
            fclose($file);
        });

        Event::listen('controller.CategoryController.index.after', function ($params) {
            $file = fopen("test.txt","a");
            fwrite($file,'After : ' . json_encode($params));
            fclose($file);
        });

    }
}

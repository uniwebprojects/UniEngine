<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;
use Uniengine\app\controller\Admin\HomeController as AdminHomeController;

// $route->get('/user/{name}', [HomeController::class, 'index'])->where('name', '[a-zA-Z]+');

$route->get('/user/{id}/{name}', function ($id, $name) {
    return $id . ' - ' . $name;
})->where('name', '[a-zA-Z]+');

// $route->prefix('admin')->group(function($route) {
//     $route->get('/', function(){
//         return 'hello';
//     });

//     $route->prefix('user')->group(function($route) {
//         $route->get('/', [AdminHomeController::class, 'index']);
//     });
// });

// $route->get('/', [HomeController::class, 'index']);
// $route->get('/contact', [ContactController::class, 'index']);
// $route->post('/contact', [ContactController::class, 'send'])->name('contact.send');

// $route->get('/user/{name}', [HomeController::class, 'index'])->where('name', '[a-zA-Z]+');

// $route->fallback(function () {
//     return view('errors.custom404');
// });



/*$route->get('/{seocat}/{newsid}-{seourl}.html', function(string $seocat, int $newsid, string $seourl) {
    return "Category: {$seocat}, News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+')->where('seocat', '[a-zA-Z0-9/\-]+');

$route->get('/{newsid}-{seourl}.html', function(int $newsid, string $seourl) {
    return "News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+');*/
<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;
use Uniengine\app\controller\Admin\HomeController as AdminHomeController;

$route->prefix('admin')->group(function($route) {
    $route->get('/', function(){
        return 'admin dashboard';
    });

    $route->prefix('user')->group(function($route) {
        $route->get('/{id}', function ($id) {
            return 'admin user ' . $id;
        });
    });
});

$route->get('/', [HomeController::class, 'index']);
$route->get('/contact', [ContactController::class, 'index']);
$route->post('/contact', [ContactController::class, 'send'])->name('contact.send');


$route->get('/{newsid}-{seourl}.html', function(int $newsid, string $seourl) {
    return "News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')
    ->where('seourl', '[a-zA-Z0-9\-]+')
    ->name('id.news');

$route->get('/{seocat}/{newsid}-{seourl}.html', function(string $seocat, int $newsid, string $seourl) {
    return "Category: {$seocat}, News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')
    ->where('seourl', '[a-zA-Z0-9\-]+')
    ->where('seocat', '[a-zA-Z0-9/\-]+')
    ->name('cat.id.news');
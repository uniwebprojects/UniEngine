<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;

$route->get('/', [HomeController::class, 'index']);
$route->get('/contact', [ContactController::class, 'index']);
$route->post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*$route->get('/{seocat}/{newsid}-{seourl}.html', function(string $seocat, int $newsid, string $seourl) {
    return "Category: {$seocat}, News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+')->where('seocat', '[a-zA-Z0-9/\-]+');

$route->get('/{newsid}-{seourl}.html', function(int $newsid, string $seourl) {
    return "News ID: {$newsid}, SEO URL: {$seourl}";
})->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+');*/
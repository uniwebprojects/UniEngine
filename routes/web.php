<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;
use Uniengine\app\controller\CategoryController;
use Uniengine\app\controller\Admin\HomeController as AdminHomeController;

$route->get('/?{lang}', [HomeController::class, 'index']);

$route->get('/?{lang}/{all}', function(string $lang, string $all){
	return $all;
});

$route->get('/?{lang}/{seocat}/{newsid}-{seourl}.html', [CategoryController::class, 'index'])->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+')->where('seocat', '[a-zA-Z0-9/\-]+')->name('cat.id.news');

$route->get('/?{lang}/contact', [ContactController::class, 'index']);
$route->post('/?{lang}/contact', [ContactController::class, 'send'])->name('contact.send');


// $route->get('/{newsid}-{seourl}.html', function(int $newsid, string $seourl) {
//     return "News ID: {$newsid}, SEO URL: {$seourl}";
// })->where('newsid', '[0-9]+')
//     ->where('seourl', '[a-zA-Z0-9\-]+')
//     ->name('id.news');
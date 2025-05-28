<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;
use Uniengine\app\controller\CategoryController;
use Uniengine\app\controller\Admin\HomeController as AdminHomeController;
use Uniengine\app\controller\RegisterController;

$route->get('/{lang}', [HomeController::class, 'index'])->name('main');

$route->get('/register', [RegisterController::class, 'index'])->name('register.index');
$route->post('/register', [RegisterController::class, 'register']);

$route->get('/contact', [ContactController::class, 'index'])->name('contact.index');
$route->post('/contact', [ContactController::class, 'send'])->name('contact.send');

$route->get('/{lang}/{seocat}/{newsid}-{seourl}', [CategoryController::class, 'index'])->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+')->where('seocat', '[a-zA-Z0-9/\-]+')->name('cat.id.news');
$route->get('/{lang}/{seocat}', [CategoryController::class, 'index'])->where('seocat', '[a-zA-Z0-9/\-]+')->name('cat');

$route->prefix('admin')->group(function ($route) {
	$route->get('/', [AdminHomeController::class, 'index']);
	$route->get('/login', function () {
		return 'admin login';
	});

	$route->prefix('categories')->group(function ($route) {
		$route->get('/add', function () {
			return 'categories add';
		});
	});
});
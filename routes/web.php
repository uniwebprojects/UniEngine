<?php

use Uniengine\app\controllers\HomeController;
use Uniengine\app\controllers\ContactController;
use Uniengine\app\controllers\CategoryController;
use Uniengine\app\controllers\Admin\HomeController as AdminHomeController;
use Uniengine\app\controllers\RegisterController;
use Uniengine\app\controllers\AboutController;
use Uniengine\app\middlewares\AuthMiddleware;
use Uniengine\app\middlewares\LoginMiddleware;
use Uniengine\app\middlewares\PathMiddleware;
use Uniengine\app\controllers\UserController;


$route->prefix('api')->group(function($route) {

	$route->prefix('users')->group(function($route) {
		$route->get('/', [UserController::class, 'index']);
		$route->post('/get', [UserController::class, 'get']);
	});

});


$route->prefix(app('admin_path'))->group(function ($route) {
	$route->get('/', [AdminHomeController::class, 'index']);
	$route->get('/login', function () {
		return 'admin login';
	})->withoutMiddleware()->middleware([LoginMiddleware::class]);

	$route->prefix('categories')->group(function ($route) {
		$route->get('/add', function () {
			return 'categories add';
		});
	});
}, [AuthMiddleware::class]);



$route->prefix('{lang}')->group(function($route) {
	$route->get('/', [HomeController::class, 'index'])->name('main');

	$route->get('/register', [RegisterController::class, 'index'])->name('register.index');
	$route->post('/register', [RegisterController::class, 'register'])->name('register.register');

	$route->get('/about', [AboutController::class, 'index'])->name('about.index');

	$route->get('/contact', [ContactController::class, 'index'])->name('contact.index');
	$route->post('/contact', [ContactController::class, 'send'])->name('contact.send');

	$route->get('/{seocat}/{newsid}/{seourl}', [CategoryController::class, 'index'])
		->where('seocat', '[a-zA-Z0-9/\-]{3,}')
		->where('newsid', '[0-9]+')
		->where('seourl', '[a-zA-Z0-9\-]+')
		->name('cat.id.news');

	$route->get('/{seocat}', [CategoryController::class, 'index'])
		->where('seocat', '[a-zA-Z0-9/\-]{3,}')
		->name('cat');
}, [PathMiddleware::class]);
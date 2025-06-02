<?php

use Uniengine\app\controllers\HomeController;
use Uniengine\app\controllers\ContactController;
use Uniengine\app\controllers\CategoryController;
use Uniengine\app\controllers\Admin\HomeController as AdminHomeController;
use Uniengine\app\controllers\RegisterController;
use Uniengine\app\controllers\AboutController;
use Uniengine\app\middlewares\AuthMiddleware;
use Uniengine\app\middlewares\LoginMiddleware;




$route->get('/{lang}', [HomeController::class, 'index'])->name('main');

$route->get('/{lang}/register', [RegisterController::class, 'index'])->name('register.index');
$route->post('/api/register', [RegisterController::class, 'register'])->name('register.register');

$route->get('/{lang}/about', [AboutController::class, 'index'])->name('about.index');

$route->get('/{lang}/contact', [ContactController::class, 'index'])->name('contact.index');
$route->post('/api/contact', [ContactController::class, 'send'])->name('contact.send');

$route->prefix('admin')->middleware([AuthMiddleware::class, LoginMiddleware::class])->group(function ($route) {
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


$route->prefix('test')->middleware([AuthMiddleware::class, LoginMiddleware::class])
->group(function ($route) {
	$route->get('/', function() {
		return 'test';
	})->withoutMiddleware();

	$route->get('/yeni', function() {
		return 'yeni';
	});
});

$route->get('/bili', function() {
	return 'bili';
})->middleware([AuthMiddleware::class,LoginMiddleware::class]);




$route->get('/{lang}/{seocat}/{newsid}/{seourl}', [CategoryController::class, 'index'])
	->where('seocat', '[a-zA-Z0-9/\-]{3,}')
	->where('newsid', '[0-9]+')
	->where('seourl', '[a-zA-Z0-9\-]+')
	->name('cat.id.news');

$route->get('/{lang}/{seocat}', [CategoryController::class, 'index'])
	->where('seocat', '[a-zA-Z0-9/\-]{3,}')
	->name('cat');
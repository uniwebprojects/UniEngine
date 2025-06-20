<?php

use Uniengine\app\controllers\HomeController;
use Uniengine\app\controllers\ContactController;
use Uniengine\app\controllers\CategoryController;
use Uniengine\app\controllers\Admin\HomeController as AdminHomeController;
use Uniengine\app\controllers\Admin\AuthController;
use Uniengine\app\controllers\RegisterController;
use Uniengine\app\controllers\AboutController;
use Uniengine\app\middlewares\AuthMiddleware;
use Uniengine\app\middlewares\LoginMiddleware;
use Uniengine\app\middlewares\PathMiddleware;
use Uniengine\app\controllers\UserController;

$route->registerGlobalMiddleware([
    PathMiddleware::class
]);

$route->get('/{lang}', [HomeController::class, 'index'])->name('main');
$route->get('/{lang}/register', [RegisterController::class, 'index'])->name('register.index');
$route->get('/{lang}/about', [AboutController::class, 'index'])->name('about.index');
$route->get('/{lang}/contact', [ContactController::class, 'index'])->name('contact.index');
$route->post('/{lang}/register', [RegisterController::class, 'register'])->name('register.register');
$route->post('/{lang}/contact', [ContactController::class, 'send'])->name('contact.send');

$route->get('/{lang}/{seocat}/{newsid}/{seourl}', [CategoryController::class, 'index'])
	->where('seocat', '[a-zA-Z0-9/\-]{5,}')
	->where('newsid', '[0-9]+')
	->where('seourl', '[a-zA-Z0-9\-]+')
	->name('cat.id.news');

$route->get('/{lang}/{seocat}', [CategoryController::class, 'index'])
	->where('seocat', '[a-zA-Z0-9/\-]{5,}')
	->name('cat');


$route->prefix('api')->group(function($route) {
	$route->prefix('users')->group(function($route) {
		$route->get('/', [UserController::class, 'index']);
		$route->post('/get', [UserController::class, 'get']);
	});
});


$route->prefix(app('admin_path'))->group(function ($route) {
	$route->get('/', [AdminHomeController::class, 'index']);
	$route->get('/home', [AdminHomeController::class, 'index']);
	$route->get('/login', [AuthController::class, 'index'])->withoutMiddleware()->middleware([LoginMiddleware::class]);
	$route->post('/login', [AuthController::class, 'login'])->withoutMiddleware()->middleware([LoginMiddleware::class])->name('admin.login');
	$route->get('/logout', [AuthController::class, 'logout'])->name('admin.logout');	

	$route->prefix('categories')->group(function ($route) {
		$route->get('/add', function () {
			return 'categories add';
		});
	});
}, [AuthMiddleware::class]);
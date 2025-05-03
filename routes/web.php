<?php

use Uniengine\app\controller\HomeController;
use Uniengine\app\controller\ContactController;
use Uniengine\app\controller\CategoryController;
use Uniengine\app\controller\Admin\HomeController as AdminHomeController;
use Uniengine\app\controller\RegisterController;

$route->get('/{lang}', [HomeController::class, 'index']);

$route->get('/register', [RegisterController::class, 'index']);
$route->post('/register', [RegisterController::class, 'register']);

$route->get('/{lang}/{seocat}/{newsid}-{seourl}.html', [CategoryController::class, 'index'])->where('newsid', '[0-9]+')->where('seourl', '[a-zA-Z0-9\-]+')->where('seocat', '[a-zA-Z0-9/\-]+')->name('cat.id.news');

$route->get('/contact', [ContactController::class, 'index']);
$route->post('/contact', [ContactController::class, 'send'])->name('contact.send');
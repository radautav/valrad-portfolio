<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\HomeController;
//use App\Http\Controllers\AboutController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioDetailController;
use App\Http\Controllers\SitemapController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->name('sitemap');

Route::redirect('/', '/ru');

Route::prefix('{locale}')
    ->where(['locale' => 'ru|ro|en'])
    ->middleware(SetLocale::class)
    ->group(function () {

        Route::get('/', [HomeController::class, 'index'])
            ->name('home');

        Route::get('/portfolio', [PortfolioController::class, 'index'])
            ->name('portfolio.index');

        Route::get('/portfolio/{slug}', [PortfolioDetailController::class, 'show'])
            ->name('portfolio.show');

        Route::view('/about', 'about.index')
            ->name('about');
    });

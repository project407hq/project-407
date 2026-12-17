<?php

use Illuminate\Support\Facades\Route;

Route::get('/bni', function () {
    return to_route('home', [
        'utm_source' => 'bni',
        'utm_medium' => 'referral',
        'utm_campaign' => 'chapter-introductions',
    ]);
})->name('bni');

Route::get('/', function () {
    if (request()->has('utm_source')) {
        session()->put('bni_referral', request()->query('utm_source') === 'bni');
    }

    return view('pages.home');
})->name('home');

Route::view('/services', 'pages.services')
    ->name('services');

Route::redirect('/services/business-websites', '/services/custom-software', 301)
    ->name('services.business-websites');

Route::view('/services/fractional-cto', 'pages.services.fractional-cto')
    ->name('services.fractional-cto');

Route::view('/services/custom-software', 'pages.services.custom-software')
    ->name('services.custom-software');

Route::view('/services/native-mobile-apps', 'pages.services.native-mobile-apps')
    ->name('services.native-mobile-apps');

Route::view('/services/ai-app-help', 'pages.services.ai-app-help')
    ->name('services.ai-app-help');

Route::view('/services/automation-integrations', 'pages.services.automation-integrations')
    ->name('services.automation-integrations');

Route::view('/approach', 'pages.work.index')->name('approach');

Route::view('/products', 'pages.products')->name('products.index');

Route::view('/products/saydee', 'pages.products.saydee')->name('products.saydee');

Route::view('/products/daysie', 'pages.products.daysie')->name('products.daysie');

Route::view('/products/maeve', 'pages.products.maeve')->name('products.maeve');

Route::view('/products/remi', 'pages.products.remi')->name('products.remi');

Route::redirect('/work', '/approach', 301)->name('work.index');

Route::redirect('/work/407-haul-away', '/approach', 301)->name('work.407-haul-away');

Route::view('/about', 'pages.about')
    ->name('about');

Route::view('/contact', 'pages.contact')
    ->name('contact');

Route::view('/privacy', 'pages.privacy')
    ->name('privacy');

Route::get('/sitemap.xml', function () {
    $urls = [
        route('home'),
        route('services'),
        route('services.custom-software'),
        route('services.native-mobile-apps'),
        route('services.ai-app-help'),
        route('services.automation-integrations'),
        route('services.fractional-cto'),
        route('approach'),
        route('products.index'),
        route('products.saydee'),
        route('products.daysie'),
        route('products.maeve'),
        route('products.remi'),
        route('about'),
        route('contact'),
    ];

    return response()
        ->view('sitemap', ['urls' => $urls])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $contents = app()->environment('production')
        ? "User-agent: *\nDisallow:\n\nSitemap: ".route('sitemap')."\n"
        : "User-agent: *\nDisallow: /\n";

    return response($contents, 200)
        ->header('Content-Type', 'text/plain');
});

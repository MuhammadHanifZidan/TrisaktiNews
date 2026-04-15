<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ======================
// HOMEPAGE → NEWS
// ======================
$routes->get('/', 'News::index');

// ======================
// STATIC PAGES
// ======================
$routes->get('/contact', 'Page::contact');
$routes->get('/allnews', 'Page::allNews');

// ======================
// PUBLIC NEWS
// ======================
$routes->get('/news', 'News::index');
$routes->get('news/all', 'News::allNews');
$routes->get('/news/(:segment)', 'News::viewNews/$1');

// ======================
// ADMIN
// ======================
$routes->group('admin', function($routes){

    $routes->get('/',     'NewsAdmin::dashboard');

    // LIST
    $routes->get('news', 'NewsAdmin::index');

    // CREATE (GET + POST)
    $routes->add('news/new', 'NewsAdmin::create');

    // PREVIEW
    $routes->get('news/(:segment)/preview', 'NewsAdmin::preview/$1');

    // EDIT (GET + POST)
    $routes->add('news/(:segment)/edit', 'NewsAdmin::edit/$1');

    // DELETE
    $routes->get('news/(:segment)/delete', 'NewsAdmin::delete/$1');

    // HERO
    $routes->get('hero/edit',   'HeroAdmin::edit');
    $routes->post('hero/update','HeroAdmin::update');

    $routes->get('about/edit',     'AdminAbout::edit');
    $routes->post('about/update',  'AdminAbout::update');

    $routes->get('contact', 'AdminContact::index');

});

$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::processRegister');

$routes->get('/logout', 'Auth::logout');
$routes->get('/profile', 'Auth::profile');
$routes->post('/contact/save', 'Contact::save');
$routes->get('about', 'About::index');
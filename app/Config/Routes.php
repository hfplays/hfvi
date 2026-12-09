<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false);
$routes->set404Override('App\Controllers\PageController::notFound');

// Canonical index redirect & Homepage
$routes->get('index.html', 'HomeController::indexRedirect');
$routes->get('/', 'HomeController::index');

// Informational pages, XML sitemap, and robots.txt
$routes->get('about', 'PageController::about');
$routes->get('privacy-policy', 'PageController::privacyPolicy');
$routes->get('sitemap.xml', 'PageController::sitemap');
$routes->get('robots.txt', 'PageController::robots');

// Contact form
$routes->get('contact', 'ContactController::index');
$routes->post('contact', 'ContactController::submit');

// Search & API
$routes->get('api/site-search', 'LauncherController::apiSiteSearch');
$routes->get('search', 'LauncherController::search');

// Launchers, releases, tutorials, and community comments
$routes->get('launchers', 'LauncherController::index');
$routes->get('tutorials', 'LauncherController::tutorialsRedirect');
$routes->get('launchers/(:segment)/releases/(:num)/tutorials/(:segment)', 'LauncherController::tutorialDetail/$1/$2/$3');
$routes->get('launchers/(:segment)/tutorials/(:segment)', 'LauncherController::tutorialRedirect/$1/$2');
$routes->get('launchers/(:segment)', 'LauncherController::detail/$1');
$routes->post('launchers/(:segment)/comments', 'LauncherController::postComment/$1');
$routes->post('launchers/(:segment)/comments/(:num)/like', 'LauncherController::likeComment/$1/$2');
$routes->post('launchers/(:segment)/comments/(:num)/report', 'LauncherController::reportComment/$1/$2');

// Legacy admin alias
$routes->get('hf-admin', 'Admin\DashboardController::hfAdminRedirect');

// Admin routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    // Public admin auth routes
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->match(['GET', 'POST'], 'logout', 'AuthController::logout');
    $routes->get('api/session', 'AuthController::sessionStatus');

    // Protected admin routes (enforced by AdminAuthFilter & AdminOriginFilter)
    $routes->get('/', 'DashboardController::index');
    $routes->get('games', 'DashboardController::gamesRedirect');
    $routes->get('comments', 'DashboardController::commentsRedirect');

    $routes->get('home-settings', 'SettingsController::homeSettings');
    $routes->post('home-settings', 'SettingsController::saveHomeSettings');
    $routes->get('ads', 'SettingsController::ads');
    $routes->post('ads', 'SettingsController::saveAds');

    $routes->get('messages', 'MessagesController::index');
    $routes->post('messages/(:num)/delete', 'MessagesController::delete/$1');
    $routes->post('messages/(:num)/toggle-read', 'MessagesController::toggleRead/$1');

    $routes->get('launcher-comments', 'CommentModerationController::index');
    $routes->post('reports/(:num)/resolve', 'CommentModerationController::resolveReport/$1');
    $routes->post('launcher-comments/(:num)/reply', 'CommentModerationController::reply/$1');
    $routes->post('launcher-comments/(:num)/delete', 'CommentModerationController::delete/$1');

    $routes->get('launchers', 'LauncherAdminController::index');
    $routes->post('launchers/save', 'LauncherAdminController::saveLauncher');
    $routes->post('launchers/(:num)/delete', 'LauncherAdminController::deleteLauncher/$1');

    $routes->post('releases/save', 'LauncherAdminController::saveRelease');
    $routes->post('releases/(:num)/delete', 'LauncherAdminController::deleteRelease/$1');

    $routes->post('tutorials/save', 'LauncherAdminController::saveTutorial');
    $routes->post('tutorials/(:num)/delete', 'LauncherAdminController::deleteTutorial/$1');

    $routes->post('videos/save', 'LauncherAdminController::saveVideo');
    $routes->post('videos/(:num)/save', 'LauncherAdminController::updateVideo/$1');
    $routes->post('videos/(:num)/delete', 'LauncherAdminController::deleteVideo/$1');
});

<?php

declare(strict_types=1);

use App\Controllers\Front\BoatController;
use App\Controllers\Front\ContactController;
use App\Controllers\Front\HomeController;
use App\Controllers\Front\PageController;
use App\Controllers\Front\ReservationController;
use App\Middleware\CsrfMiddleware;

$router->get('/', [HomeController::class, 'index']);
$router->get('/boats', [BoatController::class, 'index']);
$router->get('/boats/{slug}', [BoatController::class, 'show']);

$router->get('/reservation', [ReservationController::class, 'create']);
$router->get('/reservation/availabilities', [ReservationController::class, 'availabilities']);
$router->get('/reservation/availability-dates', [ReservationController::class, 'availabilityDates']);
$router->get('/reservation/available-boats', [ReservationController::class, 'availableBoats']);
$router->post('/reservation', [ReservationController::class, 'store'], [CsrfMiddleware::class]);
$router->get('/reservation/success', [ReservationController::class, 'success']);

$router->get('/about', [PageController::class, 'about']);

$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact', [ContactController::class, 'store'], [CsrfMiddleware::class]);

$router->get('/legal', [PageController::class, 'legal']);
$router->get('/privacy', [PageController::class, 'privacy']);

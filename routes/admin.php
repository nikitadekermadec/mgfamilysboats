<?php

declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\AvailabilityController;
use App\Controllers\Admin\BoatController;
use App\Controllers\Admin\ClientController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\EmailController;
use App\Controllers\Admin\ReservationController;
use App\Controllers\Admin\SettingController;
use App\Controllers\Admin\SumupLinkController;
use App\Controllers\Admin\ThemeController;
use App\Middleware\AdminAuthMiddleware;
use App\Middleware\CsrfMiddleware;

$adminMiddleware = [AdminAuthMiddleware::class];
$adminWriteMiddleware = [AdminAuthMiddleware::class, CsrfMiddleware::class];

$router->get('/admin/login', [AuthController::class, 'showLogin']);
$router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
$router->post('/admin/logout', [AuthController::class, 'logout'], $adminWriteMiddleware);

$router->get('/admin', [DashboardController::class, 'index'], $adminMiddleware);

$router->get('/admin/reservations', [ReservationController::class, 'index'], $adminMiddleware);
$router->get('/admin/reservations/{id}', [ReservationController::class, 'show'], $adminMiddleware);
$router->post('/admin/reservations/{id}/confirm', [ReservationController::class, 'confirm'], $adminWriteMiddleware);
$router->post('/admin/reservations/{id}/reject', [ReservationController::class, 'reject'], $adminWriteMiddleware);
$router->post('/admin/reservations/{id}/cancel', [ReservationController::class, 'cancel'], $adminWriteMiddleware);
$router->post('/admin/reservations/{id}/complete', [ReservationController::class, 'complete'], $adminWriteMiddleware);
$router->post('/admin/reservations/{id}/payment-request-sent', [ReservationController::class, 'markPaymentRequestSent'], $adminWriteMiddleware);

$router->get('/admin/clients', [ClientController::class, 'index'], $adminMiddleware);
$router->get('/admin/clients/{id}', [ClientController::class, 'show'], $adminMiddleware);

$router->get('/admin/emails', [EmailController::class, 'index'], $adminMiddleware);
$router->post('/admin/emails/send', [EmailController::class, 'send'], $adminWriteMiddleware);
$router->post('/admin/emails/{id}/resend', [EmailController::class, 'resend'], $adminWriteMiddleware);

$router->get('/admin/theme', [ThemeController::class, 'index'], $adminMiddleware);

$router->get('/admin/sumup-links', [SumupLinkController::class, 'index'], $adminMiddleware);
$router->post('/admin/sumup-links', [SumupLinkController::class, 'store'], $adminWriteMiddleware);
$router->get('/admin/sumup-links/{id}/edit', [SumupLinkController::class, 'edit'], $adminMiddleware);
$router->post('/admin/sumup-links/{id}/update', [SumupLinkController::class, 'update'], $adminWriteMiddleware);
$router->post('/admin/sumup-links/{id}/delete', [SumupLinkController::class, 'delete'], $adminWriteMiddleware);

$router->get('/admin/boats', [BoatController::class, 'index'], $adminMiddleware);
$router->get('/admin/boats/create', [BoatController::class, 'create'], $adminMiddleware);
$router->post('/admin/boats', [BoatController::class, 'store'], $adminWriteMiddleware);
$router->get('/admin/boats/{id}/edit', [BoatController::class, 'edit'], $adminMiddleware);
$router->post('/admin/boats/{id}/update', [BoatController::class, 'update'], $adminWriteMiddleware);
$router->post('/admin/boats/{id}/toggle-status', [BoatController::class, 'toggleStatus'], $adminWriteMiddleware);
// Legacy compatibility: old admin forms used /delete, but the action now only toggles publication status.
$router->post('/admin/boats/{id}/delete', [BoatController::class, 'delete'], $adminWriteMiddleware);

$router->get('/admin/availabilities', [AvailabilityController::class, 'index'], $adminMiddleware);
$router->post('/admin/availabilities', [AvailabilityController::class, 'store'], $adminWriteMiddleware);
$router->post('/admin/availabilities/priority-block', [AvailabilityController::class, 'priorityBlock'], $adminWriteMiddleware);
$router->post('/admin/availabilities/{id}/update', [AvailabilityController::class, 'update'], $adminWriteMiddleware);
$router->post('/admin/availabilities/{id}/delete', [AvailabilityController::class, 'delete'], $adminWriteMiddleware);

$router->get('/admin/settings', [SettingController::class, 'index'], $adminMiddleware);
$router->post('/admin/settings', [SettingController::class, 'update'], $adminWriteMiddleware);

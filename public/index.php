<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\DefaultController;
use App\Controllers\CalendarController;
use App\Database;
use App\Repository\UserRepository;
use App\Routing;
use App\Repository\EventRepository;


require_once dirname(__DIR__) . '/vendor/autoload.php';

session_start();

$database = (new Database())->connect();
$userRepository = new UserRepository($database);
$eventRepository = new EventRepository($database);

$routing = new Routing();

$routing->bind(
    AuthController::class,
    static fn (): AuthController => new AuthController($userRepository),
);

$routing->bind(
    DashboardController::class,
    static fn (): DashboardController => new DashboardController($eventRepository),
);

$routing->bind(
    CalendarController::class,
    static fn (): CalendarController => new CalendarController($eventRepository, $userRepository),
);

$routing->get('/login', AuthController::class, 'index');
$routing->post('/login', AuthController::class, 'index');
$routing->get('/logout', AuthController::class, 'logout');
$routing->post('/logout', AuthController::class, 'logout');
$routing->get('/dashboard', DashboardController::class, 'index');
$routing->get('/', DefaultController::class, 'index');
$routing->get('/calendar', CalendarController::class, 'index');
$routing->post('/calendar', CalendarController::class, 'index');
$routing->post('/calendar/{id}/delete', CalendarController::class, 'delete');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}

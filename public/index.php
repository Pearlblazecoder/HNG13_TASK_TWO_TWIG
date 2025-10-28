<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/utils/constants.php';

use App\controllers\AuthController;
use App\controllers\DashboardController;
use App\controllers\TicketController;
use App\controllers\LandingController;
use App\services\AuthService;
use App\services\TicketService;
use App\models\Database;

// Initialize session
session_start();

// Initialize database
$database = new Database();
$authService = new AuthService($database);
$ticketService = new TicketService($database);

// Initialize controllers
$landingController = new LandingController();
$authController = new AuthController($authService);
$dashboardController = new DashboardController($ticketService, $authService);
$ticketController = new TicketController($ticketService, $authService);

// Simple routing
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($path) {
    case '/':
        $landingController->index();
        break;
    case '/auth/login':
        if ($method === 'GET') {
            $authController->showLogin();
        } else {
            $authController->login($_POST);
        }
        break;
    case '/auth/signup':
        if ($method === 'GET') {
            $authController->showSignup();
        } else {
            $authController->signup($_POST);
        }
        break;
    case '/dashboard':
        $dashboardController->index();
        break;
    case '/tickets':
        if ($method === 'GET') {
            $ticketController->index();
        } else {
            $ticketController->create($_POST);
        }
        break;
    case '/tickets/edit':
        if ($method === 'GET') {
            $ticketController->edit($_GET['id']);
        } else {
            $ticketController->update($_POST);
        }
        break;
    case '/tickets/delete':
        $ticketController->delete($_POST['id']);
        break;
    case '/logout':
        $authController->logout();
        break;
    default:
        http_response_code(404);
        echo "Page not found";
        break;
}
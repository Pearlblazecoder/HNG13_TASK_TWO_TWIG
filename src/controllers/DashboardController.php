<?php

namespace App\controllers;
require_once __DIR__ . '/../utils/constants.php';
use App\services\TicketService;
use App\services\AuthService;

class DashboardController {
    private $ticketService;
    private $authService;

    public function __construct(TicketService $ticketService, AuthService $authService) {
        $this->ticketService = $ticketService;
        $this->authService = $authService;
    }

    public function index() {
        if (!$this->authService->isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        $userId = $this->authService->getCurrentUserId();
        $stats = $this->ticketService->getStats($userId);

        $this->render('dashboard/index.html.twig', [
            'stats' => $stats
        ]);
    }

    private function render($template, $data = []) {
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../templates');
        $twig = new \Twig\Environment($loader);
        
        echo $twig->render($template, array_merge($data, [
            'current_user' => $_SESSION[SESSION_KEY] ?? null
        ]));
    }
}
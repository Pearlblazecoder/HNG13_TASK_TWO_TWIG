<?php

namespace App\controllers;

require_once __DIR__ . '/../utils/constants.php';

use App\services\TicketService;
use App\services\AuthService;

class TicketController {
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
        $tickets = $this->ticketService->getTickets($userId);

        $this->render('tickets/index.html.twig', [
            'tickets' => $tickets
        ]);
    }

    public function create($data) {
        if (!$this->authService->isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        try {
            $errors = $this->ticketService->validateTicket($data);
            
            if (!empty($errors)) {
                $userId = $this->authService->getCurrentUserId();
                $tickets = $this->ticketService->getTickets($userId);
                
                $this->render('tickets/index.html.twig', [
                    'tickets' => $tickets,
                    'errors' => $errors,
                    'old' => $data
                ]);
                return;
            }

            $userId = $this->authService->getCurrentUserId();
            $this->ticketService->createTicket($data, $userId);
            
            header('Location: /tickets');
            exit;
        } catch (\Exception $e) {
            $userId = $this->authService->getCurrentUserId();
            $tickets = $this->ticketService->getTickets($userId);
            
            $this->render('tickets/index.html.twig', [
                'tickets' => $tickets,
                'error' => $e->getMessage(),
                'old' => $data
            ]);
        }
    }

    public function edit($id) {
        if (!$this->authService->isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        $userId = $this->authService->getCurrentUserId();
        $ticket = $this->ticketService->getTicket($id, $userId);

        if (!$ticket) {
            header('Location: /tickets');
            exit;
        }

        $this->render('tickets/form.html.twig', [
            'ticket' => $ticket,
            'editing' => true
        ]);
    }

    public function update($data) {
        if (!$this->authService->isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        try {
            $errors = $this->ticketService->validateTicket($data);
            
            if (!empty($errors)) {
                $this->render('tickets/form.html.twig', [
                    'ticket' => $data,
                    'editing' => true,
                    'errors' => $errors
                ]);
                return;
            }

            $userId = $this->authService->getCurrentUserId();
            $this->ticketService->updateTicket($data['id'], $data, $userId);
            
            header('Location: /tickets');
            exit;
        } catch (\Exception $e) {
            $this->render('tickets/form.html.twig', [
                'ticket' => $data,
                'editing' => true,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function delete($id) {
        if (!$this->authService->isAuthenticated()) {
            header('Location: /auth/login');
            exit;
        }

        try {
            $userId = $this->authService->getCurrentUserId();
            $this->ticketService->deleteTicket($id, $userId);
            
            header('Location: /tickets');
            exit;
        } catch (\Exception $e) {
            // Handle delete error
            header('Location: /tickets');
            exit;
        }
    }

    private function render($template, $data = []) {
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../templates');
        $twig = new \Twig\Environment($loader);
        
        echo $twig->render($template, array_merge($data, [
            'current_user' => $_SESSION[SESSION_KEY] ?? null
        ]));
    }
}
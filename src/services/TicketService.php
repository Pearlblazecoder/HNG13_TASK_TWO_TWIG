<?php

namespace App\services;
require_once __DIR__ . '/../utils/constants.php';
use App\models\Database;

class TicketService {
    private $db;

    public function __construct(Database $database) {
        $this->db = $database;
    }

    public function getTickets($userId) {
        return $this->db->getUserTickets($userId);
    }

    public function getTicket($id, $userId) {
        $tickets = $this->db->getUserTickets($userId);
        $filtered = array_filter($tickets, function($t) use ($id) {
            return $t['id'] == $id;
        });
        return !empty($filtered) ? reset($filtered) : null;
    }

    public function createTicket($data, $userId) {
        $tickets = $this->db->getCollection('tickets');
        
        $newTicket = [
            'id' => $this->db->getNextId('tickets'),
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 'medium',
            'userId' => $userId,
            'createdAt' => date('c'),
            'updatedAt' => date('c')
        ];

        $tickets[] = $newTicket;
        $this->db->saveCollection('tickets', $tickets);

        return $newTicket;
    }

    public function updateTicket($id, $data, $userId) {
        $tickets = $this->db->getCollection('tickets');
        
        foreach ($tickets as &$ticket) {
            if ($ticket['id'] == $id && $ticket['userId'] == $userId) {
                $ticket['title'] = $data['title'];
                $ticket['description'] = $data['description'] ?? '';
                $ticket['status'] = $data['status'];
                $ticket['priority'] = $data['priority'] ?? 'medium';
                $ticket['updatedAt'] = date('c');
                
                $this->db->saveCollection('tickets', $tickets);
                return $ticket;
            }
        }

        throw new \Exception('Ticket not found or access denied');
    }

    public function deleteTicket($id, $userId) {
        $tickets = $this->db->getCollection('tickets');
        $filtered = array_filter($tickets, function($t) use ($id, $userId) {
            return !($t['id'] == $id && $t['userId'] == $userId);
        });

        if (count($filtered) !== count($tickets)) {
            $this->db->saveCollection('tickets', array_values($filtered));
            return true;
        }

        throw new \Exception('Ticket not found or access denied');
    }

    public function getStats($userId) {
        return $this->db->getUserStats($userId);
    }

    public function validateTicket($data) {
        $errors = [];

        if (empty(trim($data['title']))) {
            $errors['title'] = 'Title is required';
        }

        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], [STATUS_OPEN, STATUS_IN_PROGRESS, STATUS_CLOSED])) {
            $errors['status'] = 'Invalid status value';
        }

        return $errors;
    }
}
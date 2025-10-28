<?php

namespace App\models;
require_once __DIR__ . '/../utils/constants.php';

class Database {
    private $dbFile;
    private $data;

    public function __construct() {
        $this->dbFile = __DIR__ . '/../../data/database.json';
        $this->loadData();
    }

    private function loadData() {
        if (!file_exists($this->dbFile)) {
            $this->data = ['users' => [], 'tickets' => []];
            $this->saveData();
        } else {
            $json = file_get_contents($this->dbFile);
            $this->data = json_decode($json, true) ?? ['users' => [], 'tickets' => []];
        }
    }

    private function saveData() {
        file_put_contents($this->dbFile, json_encode($this->data, JSON_PRETTY_PRINT));
    }

    public function getCollection($collection) {
        return $this->data[$collection] ?? [];
    }

    public function saveCollection($collection, $data) {
        $this->data[$collection] = $data;
        $this->saveData();
    }

    public function getNextId($collection) {
        $items = $this->getCollection($collection);
        if (empty($items)) return 1;
        return max(array_column($items, 'id')) + 1;
    }

    public function getUserTickets($userId) {
        $tickets = $this->getCollection('tickets');
        return array_filter($tickets, function($ticket) use ($userId) {
            return $ticket['userId'] == $userId;
        });
    }

    public function getUserStats($userId) {
        $userTickets = $this->getUserTickets($userId);
        $total = count($userTickets);
        $open = count(array_filter($userTickets, function($t) { return $t['status'] === STATUS_OPEN; }));
        $inProgress = count(array_filter($userTickets, function($t) { return $t['status'] === STATUS_IN_PROGRESS; }));
        $closed = count(array_filter($userTickets, function($t) { return $t['status'] === STATUS_CLOSED; }));

        return compact('total', 'open', 'inProgress', 'closed');
    }
}
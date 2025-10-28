<?php

namespace App\controllers;
require_once __DIR__ . '/../utils/constants.php';

class LandingController {
    public function index() {
        $this->render('landing.html.twig');
    }

    private function render($template, $data = []) {
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../templates');
        $twig = new \Twig\Environment($loader);
        
        echo $twig->render($template, array_merge($data, [
            'current_user' => $_SESSION[SESSION_KEY] ?? null
        ]));
    }
}
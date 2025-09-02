<?php

declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/model/Game.php';
require_once __DIR__ . '/controle/GameController.php';

// nova instacia, controla o fluxo
$controller = new GameController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'start':
        $controller->start();
        break;
    case 'shuffle':
        $controller->shuffle();
        break;
    case 'play':
        $controller->play();
        break;
    case 'restart':
        $controller->restart();
        break;
    default:
        $controller->index();
}

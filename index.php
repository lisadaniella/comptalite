<?php
// ===============================
// FRONT CONTROLLER - ComptaLite
// Point d'entrée unique de l'application
// ===============================

session_start();

// Autoriser les requêtes AJAX (fetch)
header('Content-Type: application/json');

// Chargement de la configuration
require_once __DIR__ . '/config/db.php';

// Récupération du controller et de l'action depuis l'URL
$controllerName = $_GET['controller'] ?? null;
$action = $_GET['action'] ?? null;

// Si aucun controller n'est précisé, on affiche le dashboard (vue)
if (!$controllerName) {
    header('Content-Type: text/html');
    require_once __DIR__ . '/views/dashboard/index.php';
    exit;
}

// Nom de classe du controller
$controllerClass = ucfirst($controllerName) . 'Controller';
$controllerFile = __DIR__ . '/controllers/' . $controllerClass . '.php';

// Vérification de l'existence du controller
if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo json_encode(['error' => 'Controller introuvable']);
    exit;
}

require_once $controllerFile;

// Instanciation du controller
$controller = new $controllerClass();

// Vérification de l'action
if (!$action || !method_exists($controller, $action)) {
    http_response_code(404);
    echo json_encode(['error' => 'Action introuvable']);
    exit;
}

// Appel de l'action
$result = $controller->$action();

// Si le controller retourne quelque chose, on l'envoie en JSON
if ($result !== null) {
    echo json_encode($result);
}

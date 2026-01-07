<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->userModel = new User($db);
    }

    // Ajouter un employé
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'nom' => $_POST['nom'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => 'employe'
        ];

        $this->userModel->create($data);
        echo json_encode(['success' => 'Employé ajouté']);
    }

    // Liste des employés
    public function index()
    {
        $users = $this->userModel->getAllEmployes();
        echo json_encode($users);
    }

    // Supprimer un employé
    public function delete()
    {
        $this->userModel->delete($_GET['id']);
        echo json_encode(['success' => 'Employé supprimé']);
    }
}

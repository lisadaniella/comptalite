<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $db;
    private $userModel;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->userModel = new User($this->db);
    }

    /**
     * Inscription du chef d’entreprise
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $data = [
            'nom'      => trim($_POST['nom']),
            'email'    => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role'     => 'admin' // chef d’entreprise
        ];

        if ($this->userModel->emailExists($data['email'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email déjà utilisé'
            ]);
            return;
        }

        $this->userModel->create($data);

        echo json_encode([
            'status' => 'success',
            'message' => 'Compte créé avec succès'
        ]);
    }

    /**
     * Connexion utilisateur (admin ou employé)
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Identifiants incorrects'
            ]);
            return;
        }

        session_start();
        $_SESSION['user'] = [
            'id'   => $user['id'],
            'nom'  => $user['nom'],
            'role' => $user['role']
        ];

        echo json_encode([
            'status' => 'success',
            'message' => 'Connexion réussie'
        ]);
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
        session_start();
        session_destroy();

        header('Location: /login.php');
        exit;
    }
}

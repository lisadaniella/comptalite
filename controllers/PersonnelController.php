<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Personnel.php';

class PersonnelController
{
    private $personnelModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->personnelModel = new Personnel($db);
    }

    // Ajouter un employé (admin uniquement)
    public function store()
    {
        session_start();

        if ($_SESSION['user']['role'] !== 'admin') {
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'user_id' => $_POST['user_id'],
            'poste' => $_POST['poste'],
            'salaire' => $_POST['salaire'],
            'date_embauche' => $_POST['date_embauche']
        ];

        $this->personnelModel->create($data);
        echo json_encode(['success' => 'Personnel ajouté']);
    }

    // Liste du personnel
    public function index()
    {
        session_start();

        if ($_SESSION['user']['role'] !== 'admin') {
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        echo json_encode($this->personnelModel->getAll());
    }

    // Modifier le personnel
    public function update()
    {
        session_start();

        if ($_SESSION['user']['role'] !== 'admin') {
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'poste' => $_POST['poste'],
            'salaire' => $_POST['salaire'],
            'id' => $_POST['id']
        ];

        $this->personnelModel->update($data);
        echo json_encode(['success' => 'Personnel mis à jour']);
    }
}

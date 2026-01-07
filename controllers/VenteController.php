<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Vente.php';

class VenteController
{
    private $venteModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->venteModel = new Vente($db);
    }

    public function store()
    {
        session_start();

        if (!in_array($_SESSION['user']['role'], ['admin', 'employe'])) {
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'article_id' => $_POST['article_id'],
            'quantite' => $_POST['quantite'],
            'prix_vente' => $_POST['prix_vente'],
            'date_vente' => date('Y-m-d')
        ];

        $this->venteModel->create($data);
        echo json_encode(['success' => 'Vente enregistrée']);
    }

    public function index()
    {
        session_start();

        if (!in_array($_SESSION['user']['role'], ['admin', 'employe'])) {
            echo json_encode(['error' => 'Accès refusé']);
            return;
        }

        echo json_encode($this->venteModel->getAll());
    }
}

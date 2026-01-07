<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Achat.php';

class AchatController
{
    private $achatModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->achatModel = new Achat($db);
    }

    // Enregistrer un achat (approvisionnement)
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'article_id' => $_POST['article_id'],
            'quantite' => $_POST['quantite'],
            'prix_unitaire' => $_POST['prix_unitaire'], // FCFA
            'date_achat' => date('Y-m-d')
        ];

        $this->achatModel->create($data);
        echo json_encode(['success' => 'Achat enregistré']);
    }

    // Historique des achats
    public function index()
    {
        echo json_encode($this->achatModel->getAll());
    }
}

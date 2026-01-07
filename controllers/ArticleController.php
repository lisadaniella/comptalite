<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Article.php';

class ArticleController
{
    private $articleModel;

    public function __construct()
    {
        $db = Database::getConnection();
        $this->articleModel = new Article($db);
    }

    // Ajouter un article
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $data = [
            'nom' => $_POST['nom'],
            'prix_achat' => $_POST['prix_achat'],   // FCFA
            'prix_vente' => $_POST['prix_vente'],   // FCFA
            'quantite' => $_POST['quantite']
        ];

        $this->articleModel->create($data);
        echo json_encode(['success' => 'Article ajouté']);
    }

    // Liste des articles
    public function index()
    {
        echo json_encode($this->articleModel->getAll());
    }

    // Supprimer un article
    public function delete()
    {
        $this->articleModel->delete($_GET['id']);
        echo json_encode(['success' => 'Article supprimé']);
    }
}

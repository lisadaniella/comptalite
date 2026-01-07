<?php

require_once 'Article.php';

class Achat
{
    private $db;
    private $articleModel;

    public function __construct($db)
    {
        $this->db = $db;
        $this->articleModel = new Article($db);
    }

    // Enregistrer un achat (+ stock)
    public function create($data)
    {
        $sql = "INSERT INTO achats (article_id, quantite, prix_unitaire, date_achat)
                VALUES (:article_id, :quantite, :prix_unitaire, :date_achat)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        // Augmenter le stock
        $this->articleModel->updateStock(
            $data['article_id'],
            $data['quantite']
        );
    }

    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM achats")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}

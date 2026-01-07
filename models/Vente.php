<?php

require_once 'Article.php';

class Vente
{
    private $db;
    private $articleModel;

    public function __construct($db)
    {
        $this->db = $db;
        $this->articleModel = new Article($db);
    }

    // Enregistrer une vente (- stock)
    public function create($data)
    {
        $sql = "INSERT INTO ventes (article_id, quantite, prix_vente, date_vente)
                VALUES (:article_id, :quantite, :prix_vente, :date_vente)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        // Diminuer le stock
        $this->articleModel->updateStock(
            $data['article_id'],
            -$data['quantite']
        );
    }

    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM ventes")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}

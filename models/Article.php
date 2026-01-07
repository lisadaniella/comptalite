<?php

class Article
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Ajouter un article
    public function create($data)
    {
        $sql = "INSERT INTO articles (nom, prix_achat, prix_vente, quantite)
                VALUES (:nom, :prix_achat, :prix_vente, :quantite)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Tous les articles
    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM articles")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mettre à jour la quantité
    public function updateStock($id, $quantite)
    {
        $stmt = $this->db->prepare(
            "UPDATE articles SET quantite = quantite + ? WHERE id = ?"
        );
        return $stmt->execute([$quantite, $id]);
    }

    // Supprimer un article
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM articles WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

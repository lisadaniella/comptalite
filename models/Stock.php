<?php
class Stock {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtenir le stock actuel d'un article
    public function getStock($article_id) {
        $stmt = $this->conn->prepare('SELECT quantity FROM articles WHERE id = ?');
        $stmt->execute([$article_id]);
        return $stmt->fetchColumn();
    }

    // Déduire une quantité du stock
    public function decreaseStock($article_id, $qty) {
        $current = $this->getStock($article_id);
        if($current >= $qty) {
            $stmt = $this->conn->prepare('UPDATE articles SET quantity = quantity - ? WHERE id = ?');
            $stmt->execute([$qty, $article_id]);
            return true;
        }
        return false; // stock insuffisant
    }

    // Ajouter une quantité au stock
    public function increaseStock($article_id, $qty) {
        $stmt = $this->conn->prepare('UPDATE articles SET quantity = quantity + ? WHERE id = ?');
        $stmt->execute([$qty, $article_id]);
    }
}
?>
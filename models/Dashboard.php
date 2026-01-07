<?php
require_once __DIR__ . '/../config/db.php';

class Dashboard {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Total des ventes du jour
    public function getVentesDuJour() {
        $stmt = $this->pdo->prepare("SELECT SUM(prix_total) as total FROM ventes WHERE DATE(date_vente) = CURDATE()");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    // Total des dépenses du jour
    public function getDepensesDuJour() {
        $stmt = $this->pdo->prepare("SELECT SUM(montant) as total FROM depenses WHERE DATE(date_depense) = CURDATE()");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    // Stock total (somme des quantités restantes)
    public function getStockTotal() {
        $stmt = $this->pdo->prepare("SELECT SUM(quantity) as total FROM articles");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    // Dernières ventes (nombre défini par $limit)
    public function getDernieresVentes($limit = 10) {
        $stmt = $this->pdo->prepare("SELECT v.id, a.nom as article, v.quantity, v.prix_total, v.date_vente 
                                     FROM ventes v
                                     JOIN articles a ON v.article_id = a.id
                                     ORDER BY v.date_vente DESC
                                     LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

<?php

class Personnel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Ajouter un employé
    public function create($data)
    {
        $sql = "INSERT INTO personnel (user_id, poste, salaire, date_embauche)
                VALUES (:user_id, :poste, :salaire, :date_embauche)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Liste du personnel
    public function getAll()
    {
        $sql = "SELECT p.id, u.nom, u.email, p.poste, p.salaire, p.date_embauche
                FROM personnel p
                JOIN users u ON p.user_id = u.id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Modifier un employé
    public function update($data)
    {
        $sql = "UPDATE personnel
                SET poste = :poste, salaire = :salaire
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}

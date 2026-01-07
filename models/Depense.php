<?php

class Depense
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO depenses (libelle, montant, type, date_depense)
                VALUES (:libelle, :montant, :type, :date_depense)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM depenses")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM depenses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

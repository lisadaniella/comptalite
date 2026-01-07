<?php

class User
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Créer un utilisateur (admin ou employé)
    public function create($data)
    {
        $sql = "INSERT INTO users (nom, email, password, role)
                VALUES (:nom, :email, :password, :role)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Trouver par email
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Vérifier si email existe
    public function emailExists($email)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Récupérer un user par ID
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT id, nom, email, role FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

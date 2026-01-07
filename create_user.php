<?php
require_once 'config/db.php';

$nom = 'Admin Test';
$email = 'admin@test.com';
$password = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (nom, email, password) VALUES (:nom, :email, :password)");
$stmt->execute(['nom' => $nom, 'email' => $email, 'password' => $password]);

echo "Utilisateur créé !";

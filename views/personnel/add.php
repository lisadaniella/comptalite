<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../../login.php');

// Connexion à la base de données
require_once __DIR__ . '/../../config/db.php';


$message = '';
if(isset($_POST['submit'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO employes (nom,email,role,password) VALUES (?,?,?,?)");
    if($stmt->execute([$nom,$email,$role,$password])){
        $message = "Employé ajouté avec succès !";
    } else {
        $message = "Erreur lors de l'ajout.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Employé - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] p-8">

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Ajouter un employé</h2>
    <?php if($message) echo "<p class='mb-4 text-green-600'>$message</p>"; ?>
    <form method="POST" class="flex flex-col gap-4">
        <input type="text" name="nom" placeholder="Nom complet" required class="p-2 border rounded">
        <input type="email" name="email" placeholder="Email" required class="p-2 border rounded">
        <select name="role" required class="p-2 border rounded">
            <option value="">Sélectionnez un rôle</option>
            <option value="Vente">Vente</option>
            <option value="Stock">Stock</option>
            <option value="Admin">Admin</option>
        </select>
        <input type="password" name="password" placeholder="Mot de passe" required class="p-2 border rounded">
        <button type="submit" name="submit" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#6D28D9]">Ajouter</button>
    </form>
    <a href="list.php" class="text-[#4C1D95] mt-4 inline-block">← Retour à la liste</a>
</div>

</body>
</html>

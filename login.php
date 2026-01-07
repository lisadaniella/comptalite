<?php
session_start();
require_once __DIR__ . '/config/db.php';

$message = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $message = 'Tous les champs sont obligatoires.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'email' => $user['email']
            ];
            $success = 'Connexion réussie ! Redirection vers le dashboard...';
        } else {
            $message = 'Email ou mot de passe incorrect.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded-2xl shadow-xl w-96">
    <h1 class="text-3xl font-bold mb-6 text-center text-purple-600">Se connecter</h1>

    <?php if ($message): ?>
        <p class="text-center text-red-500 mb-4"><?= $message ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="text-center text-green-600 mb-4"><?= $success ?></p>
        <script>
            setTimeout(() => {
                window.location.href = 'views/dashboard/index.php';
            }, 1500);
        </script>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-4">
            <label class="block mb-1 text-purple-600 font-semibold" for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="exemple@email.com"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">
        </div>

        <div class="mb-6 relative">
            <label class="block mb-1 text-purple-600 font-semibold" for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required placeholder="Mot de passe"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 pr-10">
            <span onclick="togglePassword('password')" class="absolute right-3 top-9 cursor-pointer text-purple-600">👁️</span>
        </div>

        <button type="submit"
                class="w-full bg-purple-600 text-white py-2 rounded-lg font-bold hover:bg-purple-700 transition duration-300">
            Se connecter
        </button>
    </form>

    <p class="text-center mt-4 text-purple-600">Pas encore de compte ? <a href="register.php" class="underline font-semibold">Créer un compte</a></p>
</div>

<script>
    function togglePassword(id) {
        const field = document.getElementById(id);
        field.type = field.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>

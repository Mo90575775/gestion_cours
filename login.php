<?php
session_start();
require_once 'config/database.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<div style='background:#fee; color:#900; padding:10px;'>
                Utilisateur introuvable pour l’email : <strong>" . htmlspecialchars($email) . "</strong><br>
                Vérifie que cet email est bien présent dans la base.
        </div>";
        $erreur = "Utilisateur introuvable dans la base.";
    

    } elseif ($user && $motdepasse === $user['mot_de_passe']) {
        $erreur = "Mot de passe incorrect.";
    } else {
        $_SESSION['user'] = $user;

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] === 'etudiant') {
            header("Location: etudiant/dashboard.php");
        } elseif ($user['role'] === 'enseignant') {
            header("Location: enseignant/dashboard.php");
        } else {
            $erreur = "Rôle utilisateur inconnu.";
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 400px;">
    <h3 class="text-center">🔐 Connexion</h3>
    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe :</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
</div>
</body>
</html>

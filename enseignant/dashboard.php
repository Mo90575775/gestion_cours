<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

$enseignant_id = $_SESSION['user']['id'];

// Récupérer les matières de cet enseignant
$stmt = $pdo->prepare("SELECT * FROM matieres WHERE id = ?");
$stmt->execute([$id]);
$matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Enseignant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> 👨‍🏫</h3>

    <hr>
    <h4>📘 Mes matières</h4>
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Nom</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($matieres as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['nom']) ?></td>
                    <td>
                        <a href="noter_etudiants.php?matiere_id=<?= $m['id'] ?>" class="btn btn-success btn-sm">📋 Noter les étudiants</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../logout.php" class="btn btn-danger mt-3">Déconnexion</a>
</div>
</body>
</html>

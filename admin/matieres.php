<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

$stmt = $pdo->prepare("
    SELECT 
        m.id, 
        m.nom_matiere, 
        u.nom AS nom_enseignant,
        u.prenom AS prenom_enseignant
    FROM matieres m
    LEFT JOIN utilisateurs u ON m.id_enseignant = u.id
    ORDER BY m.nom_matiere
");
$stmt->execute();
$matieress = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Matières</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Liste des matières</h3>
    <a href="ajouter_matiere.php" class="btn btn-primary mb-3">➕ Ajouter une matière</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nom matière</th>
                <th>Enseignant</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matieress as $matieres): ?>
            <tr>
                <td><?= $matieres['id'] ?></td>
                <td><?= htmlspecialchars($matieres['nom_matiere']) ?></td>
                <td>
                    <?= $matieres['nom_enseignant'] && $matieres['prenom_enseignant']
                        ? htmlspecialchars($matieres['nom_enseignant'] . ' ' . $matieres['prenom_enseignant'])
                        : "Aucun enseignant"
                    ?>
                </td>
                <td>
                    <a href="modifier_matiere.php?id=<?= $matieres['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer_matiere.php?id=<?= $matieres['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>

<?php
session_start();

// Vérifier que l'utilisateur est connecté et est étudiant
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'etudiant') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

$etudiant_id = $_SESSION['user']['id'];

/* ------------------------------
   RÉCUPÉRER LES MATIÈRES DE L’ÉTUDIANT
   ------------------------------ */

$sqlCours = "
    SELECT 
        m.nom_matiere, 
        u.nom AS nom_ens, 
        u.prenom AS prenom_ens
    FROM matieres m
    JOIN utilisateurs u ON m.id_enseignant = u.id
";
$stmtCours = $pdo->prepare($sqlCours);
$stmtCours->execute();
$cours = $stmtCours->fetchAll(PDO::FETCH_ASSOC);

/* ------------------------------
   RÉCUPÉRER LES NOTES DE L’ÉTUDIANT
   ------------------------------ */

$sqlNotes = "
    SELECT 
        n.note,
        m.nom_matiere AS matiere
    FROM notes n
    JOIN matieres m ON n.id_matiere = m.id
    WHERE n.id_etudiant = ?
";
$stmtNotes = $pdo->prepare($sqlNotes);
$stmtNotes->execute([$etudiant_id]);
$notes = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom']) ?> 👋</h3>

    <hr>

    <!-- Liste des cours -->
    <h4>📚 Mes matières</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Matière</th>
                <th>Enseignant</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cours as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['nom_matiere']) ?></td>
                    <td><?= htmlspecialchars($c['nom_ens'] . ' ' . $c['prenom_ens']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Notes de l'étudiant -->
    <h4>📊 Mes notes</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Matière</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($notes) > 0): ?>
                <?php foreach ($notes as $n): ?>
                    <tr>
                        <td><?= htmlspecialchars($n['matiere']) ?></td>
                        <td><?= htmlspecialchars($n['note']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2" class="text-center">Aucune note disponible</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="../logout.php" class="btn btn-danger mt-3">Déconnexion</a>
</div>
</body>
</html>

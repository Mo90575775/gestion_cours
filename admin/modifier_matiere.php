<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

// Vérifier que l'id est présent dans l'URL
if (!isset($_GET['id'])) {
    header("Location: matieres.php");
    exit;
}

$id = $_GET['id'];

// Récupérer la matière actuelle
$stmt = $pdo->prepare("SELECT * FROM matieres WHERE id = ?");
$stmt->execute([$id]);
$matiere = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$matiere) {
    echo "<h3>Matière introuvable !</h3>";
    exit;
}

// Récupérer la liste des enseignants
$ens_stmt = $pdo->prepare("SELECT id, nom, prenom FROM utilisateurs WHERE role = 'enseignant'");
$ens_stmt->execute();
$enseignants = $ens_stmt->fetchAll(PDO::FETCH_ASSOC);

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_matiere = trim($_POST['nom_matiere']);
    $enseignant_id = $_POST['enseignant_id'];

    $update = $pdo->prepare("UPDATE matieres SET nom_matiere = ?, id_enseignant = ? WHERE id = ?");
    $update->execute([$nom_matiere, $enseignant_id, $id]);

    header("Location: matieres.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une matière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>✏️ Modifier la matière</h3>

    <form method="POST" class="card p-4">

        <div class="mb-3">
            <label class="form-label">Nom de la matière :</label>
            <input type="text" name="nom_matiere" value="<?= htmlspecialchars($matiere['nom_matiere']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Enseignant :</label>
            <select name="enseignant_id" class="form-select" required>
                <?php foreach ($enseignants as $ens): ?>
                    <option value="<?= $ens['id'] ?>"
                        <?= $ens['id'] == $matiere['id_enseignant'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ens['nom'] . ' ' . $ens['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Modifier</button>
        <a href="matieres.php" class="btn btn-secondary">Annuler</a>
    </form>

</div>
</body>
</html>

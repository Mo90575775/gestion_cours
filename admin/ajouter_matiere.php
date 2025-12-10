<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

// Récupérer la liste des enseignants
$stmt = $pdo->prepare("SELECT id, nom, prenom FROM utilisateurs WHERE role = 'enseignant'");
$stmt->execute();
$enseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_matiere = trim($_POST['nom_matiere']);
    $enseignant_id = $_POST['enseignant_id'];

    if (!empty($nom_matiere)) {
        $insert = $pdo->prepare("INSERT INTO matieres (nom_matiere, id_enseignant) VALUES (?, ?)");
        $insert->execute([$nom_matiere, $enseignant_id]);

        header("Location: matieres.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une matière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>➕ Ajouter une matière</h3>

    <form method="POST" class="card p-4">

        <div class="mb-3">
            <label class="form-label">Nom de la matière :</label>
            <input type="text" name="nom_matiere" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Enseignant :</label>
            <select name="enseignant_id" class="form-select" required>
                <option value="">-- Choisir un enseignant --</option>
                <?php foreach ($enseignants as $ens): ?>
                    <option value="<?= $ens['id'] ?>">
                        <?= htmlspecialchars($ens['nom'] . ' ' . $ens['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="matieres.php" class="btn btn-secondary">Annuler</a>
    </form>

</div>
</body>
</html>

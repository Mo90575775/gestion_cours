<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier matière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Modifier une matière</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nom de la matière</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($matiere['nom']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Enseignant</label>
            <select name="enseignant_id" class="form-select" required>
                <?php foreach ($enseignants as $ens): ?>
                    <option value="<?= $ens['id'] ?>" <?= $ens['id'] == $matiere['enseignant_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ens['nom'] . ' ' . $ens['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Modifier</button>
        <a href="matieres.php" class="btn btn-secondary">Retour</a>
    </form>
</div>
</body>
</html>

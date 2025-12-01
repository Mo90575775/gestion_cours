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
  <title>Modifier utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Modifier un utilisateur (<?= ucfirst($user['role']) ?>)</h3>
  <form method="POST">
    <div class="mb-3">
      <label>Nom</label>
      <input type="text" name="nom" value="<?= $user['nom'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Prénom</label>
      <input type="text" name="prenom" value="<?= $user['prenom'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Téléphone</label>
      <input type="text" name="telephone" value="<?= $user['telephone'] ?>" class="form-control">
    </div>

    <?php if ($user['role'] === 'etudiant'): ?>
      <div class="mb-3">
        <label>Année d'entrée</label>
        <input type="number" name="annee_entree" value="<?= $infoSpecifique['annee_entree'] ?>" class="form-control">
      </div>
    <?php elseif ($user['role'] === 'enseignant'): ?>
      <div class="mb-3">
        <label>Date de prise de fonction</label>
        <input type="date" name="date_prise_fonction" value="<?= $infoSpecifique['date_prise_fonction'] ?>" class="form-control">
      </div>
      <div class="mb-3">
        <label>Département</label>
        <input type="text" name="departement" value="<?= $infoSpecifique['departement'] ?>" class="form-control">
      </div>
      <div class="mb-3">
        <label>Indice</label>
        <input type="text" name="indice" value="<?= $infoSpecifique['indice'] ?>" class="form-control">
      </div>
    <?php endif; ?>

    <button type="submit" class="btn btn-primary">Modifier</button>
    <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
  </form>
</div>
</body>
</html>

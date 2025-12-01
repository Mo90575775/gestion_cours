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
  <title>Admin - Tableau de bord</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">ESCEP - Admin</a>
    <div class="d-flex">
      <a href="../logout.php" class="btn btn-outline-light">Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3>Tableau de bord Administrateur</h3>
  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card border-primary">
        <div class="card-body">
          <h5 class="card-title">Gestion des utilisateurs</h5>
          <p class="card-text">Ajouter, modifier ou supprimer les étudiants et enseignants.</p>
          <a href="utilisateurs.php" class="btn btn-primary">Accéder</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-success">
        <div class="card-body">
          <h5 class="card-title">Gestion des matières</h5>
          <p class="card-text">Ajouter, modifier ou supprimer les cours dispensés.</p>
          <a href="matieres.php" class="btn btn-success">Accéder</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-warning">
        <div class="card-body">
          <h5 class="card-title">Gestion des notes</h5>
          <p class="card-text">Consulter et modifier les notes des étudiants.</p>
          <a href="notes.php" class="btn btn-warning">Accéder</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

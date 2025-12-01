<?php
session_start();
require_once '../config/database.php'; 
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'];

   
    $mot_de_passe_hash = $mot_de_passe;

    try {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, telephone, motdepasse, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $telephone, $mot_de_passe_hash, $role]);
        header("Location: utilisateurs.php");
        exit;
    } catch (PDOException $e) {
        $erreur = "Erreur lors de l'ajout : " . $e->getMessage();
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
    function afficherChampsSpecifiques() {
        const role = document.getElementById('role').value;
        document.getElementById('champs_etudiant').style.display = (role === 'etudiant') ? 'block' : 'none';
        document.getElementById('champs_enseignant').style.display = (role === 'enseignant') ? 'block' : 'none';
    }
    </script>
</head>
<body>
<div class="container mt-4">
    <h3>Ajouter un utilisateur</h3>
    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $erreur ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Rôle</label>
            <select name="role" id="role" onchange="afficherChampsSpecifiques()" class="form-select" required>
                <option value="">-- Choisir un rôle --</option>
                <option value="etudiant">Étudiant</option>
                <option value="enseignant">Enseignant</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control">
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>

        <div id="champs_etudiant" style="display:none;">
            <div class="mb-3">
                <label>Année d'entrée</label>
                <input type="number" name="annee_entree" class="form-control">
            </div>
        </div>

        <div id="champs_enseignant" style="display:none;">
            <div class="mb-3">
                <label>Date de prise de fonction</label>
                <input type="date" name="date_prise_fonction" class="form-control">
            </div>
            <div class="mb-3">
                <label>Département</label>
                <input type="text" name="departement" class="form-control">
            </div>
            <div class="mb-3">
                <label>Indice</label>
                <input type="text" name="indice" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="utilisateurs.php" class="btn btn-secondary">Retour</a>
    </form>
</div>
</body>
</html>

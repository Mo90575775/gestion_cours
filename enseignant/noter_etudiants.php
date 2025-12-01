<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'enseignant') {
    header("Location: ../login.php");
    exit;
}
require_once '../connexion_db.php';

$enseignant_id = $_SESSION['user']['id'];
$matiere_id = $_GET['matiere_id'] ?? null;

if (!$matiere_id) {
    echo "Matière non spécifiée.";
    exit;
}

// Vérifier que cette matière appartient à l'enseignant connecté
$stmt = $conn->prepare("SELECT * FROM matieres WHERE id = ? AND enseignant_id = ?");
$stmt->execute([$matiere_id, $enseignant_id]);
$matiere = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$matiere) {
    echo "Accès non autorisé à cette matière.";
    exit;
}

// Récupérer tous les étudiants
$stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE role = 'etudiant'");
$stmt->execute();
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Enregistrer les notes si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['notes'] as $etudiant_id => $note) {
        if ($note === '') continue;

        // Vérifier si une note existe déjà
        $check = $conn->prepare("SELECT id FROM notes WHERE etudiant_id = ? AND matiere_id = ?");
        $check->execute([$etudiant_id, $matiere_id]);
        if ($check->fetch()) {
            $update = $conn->prepare("UPDATE notes SET note = ? WHERE etudiant_id = ? AND matiere_id = ?");
            $update->execute([$note, $etudiant_id, $matiere_id]);
        } else {
            $insert = $conn->prepare("INSERT INTO notes (etudiant_id, matiere_id, note) VALUES (?, ?, ?)");
            $insert->execute([$etudiant_id, $matiere_id, $note]);
        }
    }
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Noter les étudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h4>📝 Noter les étudiants – <?= htmlspecialchars($matiere['nom']) ?></h4>
    <form method="POST">
        <table class="table table-bordered">
            <thead><tr><th>Nom</th><th>Prénom</th><th>Note</th></tr></thead>
            <tbody>
                <?php foreach ($etudiants as $et): 
                    // Récupérer la note existante
                    $stmt = $conn->prepare("SELECT note FROM notes WHERE etudiant_id = ? AND matiere_id = ?");
                    $stmt->execute([$et['id'], $matiere_id]);
                    $note = $stmt->fetchColumn();
                ?>
                    <tr>
                        <td><?= htmlspecialchars($et['nom']) ?></td>
                        <td><?= htmlspecialchars($et['prenom']) ?></td>
                        <td><input type="number" name="notes[<?= $et['id'] ?>]" value="<?= $note ?>" class="form-control" step="0.1" min="0" max="20"></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn btn-primary">💾 Enregistrer les notes</button>
        <a href="dashboard.php" class="btn btn-secondary">Retour</a>
    </form>
</div>
</body>
</html>

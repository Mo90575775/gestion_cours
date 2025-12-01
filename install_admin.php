<?php
require_once 'config/database.php';

$email = 'faroukmossa35@gmail.com';
$motdepasse = password_hash('Mo90575774', PASSWORD_DEFAULT); // Hash sécurisé
$role = 'admin';

$check = $conn->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$check->execute([$email]);

if ($check->fetch()) {
    echo "✅ L'utilisateur existe déjà.";
} else {
    $stmt = $conn->prepare("INSERT INTO utilisateurs (email, mot_de_passe, role) VALUES (?, ?, ?)");
    $stmt->execute([$email, $motdepasse, $role]);
    echo "✅ Administrateur ajouté avec succès.";
}
?>

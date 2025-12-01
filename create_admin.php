<?php
require_once 'config/database.php';

$email = 'faroukmossa35@gmail.com';
$password = password_hash('Mo90575774', PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
$stmt->execute(['Moussa', 'Farouk', $email, $password, $role]);

echo "✅ Administrateur ajouté.";
?>

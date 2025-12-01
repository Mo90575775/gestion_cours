<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}


// Supprimer les données spécifiques
$conn->prepare("DELETE FROM etudiants WHERE id=?")->execute([$id]);
$conn->prepare("DELETE FROM enseignants WHERE id=?")->execute([$id]);

// Supprimer l'utilisateur
$conn->prepare("DELETE FROM utilisateurs WHERE id=?")->execute([$id]);

header("Location: utilisateurs.php");
exit;
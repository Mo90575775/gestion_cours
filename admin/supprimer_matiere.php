<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require_once '../connexion_db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: matieres.php");
    exit;
}

// Supprimer la matière
$stmt = $conn->prepare("DELETE FROM matieres WHERE id = ?");
$stmt->execute([$id]);

header("Location: matieres.php");
exit;

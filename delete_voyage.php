<?php
session_start();
require_once "config/db.php";

// Sécurité : admin seulement
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Vérifier l'ID du voyage
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID du voyage manquant");
}

$voyage_id = (int) $_GET['id'];

// Vérifier que le voyage existe
$check = $conn->prepare("SELECT id FROM voyages WHERE id = ?");
$check->bind_param("i", $voyage_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    die("❌ Ce voyage n'existe pas");
}

// Supprimer le voyage
$stmt = $conn->prepare("DELETE FROM voyages WHERE id = ?");
$stmt->bind_param("i", $voyage_id);

if ($stmt->execute()) {
    // Redirection après suppression
    header("Location: dashboard.php#voyages");
    exit;
} else {
    die("❌ Erreur lors de la suppression : " . $stmt->error);
}

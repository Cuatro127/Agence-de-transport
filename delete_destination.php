<?php
session_start();
require_once "config/db.php";

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Vérifier l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID de destination manquant");
}

$destination_id = (int) $_GET['id'];

// Vérifier si la destination est utilisée dans un voyage
$check = $conn->prepare("SELECT id FROM voyages WHERE destination_id = ?");
$check->bind_param("i", $destination_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("❌ Impossible de supprimer cette destination car elle est utilisée dans un ou plusieurs voyages.");
}

// Supprimer la destination
$stmt = $conn->prepare("DELETE FROM destinations WHERE id = ?");
if (!$stmt) {
    die("Erreur SQL : " . $conn->error);
}

$stmt->bind_param("i", $destination_id);

if ($stmt->execute()) {
    header("Location: dashboard.php#services");
    exit;
} else {
    die("❌ Erreur lors de la suppression : " . $stmt->error);
}

<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID de l'agence manquant");
}

$agence_id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM agence WHERE id = ?");
if (!$stmt) {
    die("Erreur SQL : " . $conn->error);
}

$stmt->bind_param("i", $agence_id);

if ($stmt->execute()) {
    header("Location: dashboard.php#services");
    exit;
} else {
    die("❌ Erreur lors de la suppression : " . $stmt->error);
}
?>

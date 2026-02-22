<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'], $_GET['action'])){
    die("Paramètres manquants.");
}

$id = (int) $_GET['id'];
$action = $_GET['action'];

if(!in_array($action, ['valider','annuler'])){
    die("Action invalide.");
}

$statut = $action === 'valider' ? 'confirmee' : 'annulee';

$stmt = $conn->prepare("UPDATE reservations SET statut=? WHERE id=?");
$stmt->bind_param("si", $statut, $id);
$stmt->execute();
$stmt->close();

header("Location: dashboard.php?msg=Réservation mise à jour");
exit;

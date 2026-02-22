<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sécurité : vérifier que tout existe
    if (
        empty($_POST['bus_id']) ||
        empty($_POST['destination_id']) ||
        empty($_POST['date_voyage']) ||
        empty($_POST['heure_depart']) ||
        empty($_POST['heure_arrivee']) ||
        empty($_POST['places_disponibles']) ||
        empty($_POST['prix'])
    ) {
        die("❌ Tous les champs sont obligatoires");
    }

    $bus_id = (int) $_POST['bus_id'];
    $destination_id = (int) $_POST['destination_id'];
    $date_voyage = $_POST['date_voyage'];
    $heure_depart = $_POST['heure_depart'];
    $heure_arrivee = $_POST['heure_arrivee'];
    $places = (int) $_POST['places_disponibles'];
    $prix = (float) $_POST['prix'];

    // 🔍 Vérifier que la destination existe vraiment
    $check = $conn->prepare("SELECT id FROM destinations WHERE id = ?");
    $check->bind_param("i", $destination_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        die("❌ Destination invalide");
    }

    // ✅ Insertion du voyage
    $stmt = $conn->prepare("
        INSERT INTO voyages
        (bus_id, destination_id, date_voyage, heure_depart, heure_arrivee, places_disponibles, prix)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    if(!$stmt){
        die("Erreur SQL : ".$conn->error);
    }

    $stmt->bind_param(
        "iisssid",
        $bus_id,
        $destination_id,
        $date_voyage,
        $heure_depart,
        $heure_arrivee,
        $places,
        $prix
    );

    if($stmt->execute()){
        header("Location: dashboard.php#voyages");
        exit;
    } else {
        die("❌ Erreur lors de l'ajout du voyage : ".$stmt->error);
    }
}

<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom_agence = trim($_POST['nom_agence']);
    $ville      = trim($_POST['ville']);
    $adresse    = trim($_POST['adresse']);
    $telephone  = trim($_POST['telephone']);
    $email      = trim($_POST['email']);

    // 🔹 Validation simple
    if(empty($nom_agence) || empty($ville) || empty($adresse) || empty($telephone) || empty($email)){
        die("Tous les champs sont obligatoires.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("Email invalide.");
    }

    // 🔹 Connexion DB
    $conn = new mysqli("localhost","root","","agence");
    if($conn->connect_error) die("Erreur de connexion : ".$conn->connect_error);

    // 🔹 Préparer la requête
    $stmt = $conn->prepare("INSERT INTO agence (nom_agence, ville, adresse, telephone, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nom_agence, $ville, $adresse, $telephone, $email);

    if($stmt->execute()){
        // Redirection vers dashboard avec succès
        header("Location: dashboard.php?msg=Agence ajoutée avec succès");
        exit;
    } else {
        die("Erreur lors de l'ajout : ".$stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    die("Accès interdit.");
}
?>

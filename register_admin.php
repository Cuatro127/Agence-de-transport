<?php
// Connexion à la base de données


require_once "config/db.php";


// Données de l'admin
$nom = "Cynthia";
$prenom = "Admin";
$email = "cynthia@gmail.com";
$motdepasse = "cynthia";
$role = "admin";

// Hachage du mot de passe
$motdepasse_hache = password_hash($motdepasse, PASSWORD_DEFAULT);

// Vérifier si l'admin existe déjà
$check = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "❌ Cet admin existe déjà.";
} else {
    // Insertion de l'admin
    $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, date_creation) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssss", $nom, $prenom, $email, $motdepasse_hache, $role);

    if ($stmt->execute()) {
        echo "✅ Admin enregistré avec succès !<br>";
        echo "📧 Email : cynthia@gmail.com<br>";
        echo "🔑 Mot de passe : cynthia";
    } else {
        echo "❌ Erreur lors de l'enregistrement : " . $stmt->error;
    }
}

$conn->close();
?>

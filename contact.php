<?php
// 🔹 Connexion à la base de données
require_once "config/db.php";

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$messageEnvoye = false;
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $sujet = trim($_POST["sujet"]);
    $message = trim($_POST["message"]);

    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Adresse email invalide.";
    } else {
        // 🔹 Insertion sécurisée
        $stmt = $conn->prepare(
            "INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nom, $email, $sujet, $message);

        if ($stmt->execute()) {
            $messageEnvoye = true;
        } else {
            $erreur = "Erreur lors de l'envoi du message.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contact</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}
body{
    background:#f4f4f4;
    margin:0;
}
.container{
    max-width:600px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
h2{
    text-align:center;
    color:#4361ee;
    margin-bottom:20px;
}
input, textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:1rem;
}
textarea{
    resize:none;
    height:120px;
}
button{
    width:100%;
    padding:12px;
    background:#4361ee;
    border:none;
    color:white;
    font-size:1rem;
    border-radius:25px;
    cursor:pointer;
}
button:hover{
    opacity:0.9;
}
.success{
    background:#d1fae5;
    color:#065f46;
    padding:12px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
}
.error{
    background:#fee2e2;
    color:#991b1b;
    padding:12px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
}
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#4361ee;
}
</style>
</head>

<body>

<div class="container">
    <h2>📩 Contactez-nous</h2>

    <?php if ($messageEnvoye): ?>
        <div class="success">
            Votre message a été envoyé avec succès.
        </div>
    <?php elseif ($erreur): ?>
        <div class="error">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Votre nom" required>
        <input type="email" name="email" placeholder="Votre email" required>
        <input type="text" name="sujet" placeholder="Sujet" required>
        <textarea name="message" placeholder="Votre message..." required></textarea>
        <button type="submit">Envoyer le message</button>
    </form>

    <a href="dashboard_client.php" class="back">⬅ Retour à l’accueil</a>
</div>

</body>
</html>

<?php $conn->close(); ?>

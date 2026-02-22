<?php
session_start();
require_once "config/db.php";

$show_login = true; // Par défaut, montrer le formulaire de connexion
$register_success_message = "";

// INSCRIPTION CLIENT
if(isset($_POST['register'])) {
    $nom = trim($conn->real_escape_string($_POST['nom']));
    $prenom = trim($conn->real_escape_string($_POST['prenom']));
    $email = trim($conn->real_escape_string($_POST['email']));
    $mot_de_passe = $_POST['mot_de_passe'];
    
    // Validation des données
    if(empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        $register_error = "Tous les champs sont obligatoires.";
        $show_login = false; // Reste sur le formulaire d'inscription
    } elseif(strlen($mot_de_passe) < 6) {
        $register_error = "Le mot de passe doit contenir au moins 6 caractères.";
        $show_login = false;
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Email invalide.";
        $show_login = false;
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check = $stmt->get_result();
        
        if($check->num_rows > 0){
            $register_error = "Cet email est déjà utilisé.";
            $show_login = false;
        } else {
            // Hash du mot de passe
            $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);
            
            // Insertion avec requête préparée
            $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')");
            $stmt->bind_param("ssss", $nom, $prenom, $email, $mot_de_passe_hash);
            
            if($stmt->execute()) {
                $register_success_message = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
                $show_login = true; // Basculer vers le formulaire de connexion
                
                // Réinitialiser les valeurs pour éviter la réédition
                unset($_POST);
            } else {
                $register_error = "Erreur lors de la création du compte. Veuillez réessayer.";
                $show_login = false;
            }
        }
        $stmt->close();
    }
}

// CONNEXION
if(isset($_POST['login'])) {
    $email = trim($conn->real_escape_string($_POST['email']));
    $mot_de_passe = $_POST['mot_de_passe'];

    if(empty($email) || empty($mot_de_passe)) {
        $login_error = "Email et mot de passe sont obligatoires.";
    } else {
        // Utilisation de requête préparée pour éviter les injections SQL
        $stmt = $conn->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result && $result->num_rows == 1){
            $user = $result->fetch_assoc();
            if(password_verify($mot_de_passe, $user['mot_de_passe'])){
                // Authentification réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nom'] = $user['nom'];
                $_SESSION['prenom'] = $user['prenom'];
                $_SESSION['role'] = $user['role'];
                
                // Régénérer l'ID de session pour prévenir le fixation attack
                session_regenerate_id(true);

                if($user['role'] == 'admin'){
                    header("Location: dashboard.php");
                } else {
                    header("Location: dashboard_client.php");
                }
                exit;
            } else {
                $login_error = "Mot de passe incorrect.";
            }
        } else {
            $login_error = "Aucun utilisateur trouvé avec cet email.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion / Inscription - Agence de Transport</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f5f7fa, #e4edf5);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    width: 400px;
    max-width: 90%;
}
h2 {
    text-align: center;
    color: #4361ee;
    margin-bottom: 1.5rem;
}
form {
    display: flex;
    flex-direction: column;
}
input {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
}
button {
    padding: 12px;
    background: #4361ee;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background: #3a56d4;
}
p {
    text-align: center;
}
.error {
    color: #dc3545;
    margin-bottom: 15px;
    text-align: center;
    padding: 10px;
    background-color: #f8d7da;
    border-radius: 6px;
    border: 1px solid #f5c6cb;
}
.success {
    color: #28a745;
    margin-bottom: 15px;
    text-align: center;
    padding: 10px;
    background-color: #d4edda;
    border-radius: 6px;
    border: 1px solid #c3e6cb;
}
.toggle {
    text-align: center;
    margin-top: 10px;
    cursor: pointer;
    color: #4361ee;
    font-weight: 500;
}
.toggle:hover {
    text-decoration: underline;
}
.back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #6c757d;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.back-btn:hover {
    background: #5a6268;
    text-decoration: none;
    color: white;
}
</style>
<script>
window.onload = function() {
    // Afficher le bon formulaire selon l'état PHP
    <?php if(isset($show_login) && $show_login): ?>
        showLogin();
    <?php else: ?>
        showRegister();
    <?php endif; ?>
};

function showRegister(){
    document.getElementById('login-form').style.display = 'none';
    document.getElementById('register-form').style.display = 'block';
    // Réinitialiser les messages d'erreur
    document.getElementById('register-error')?.remove();
    document.getElementById('login-error')?.remove();
}

function showLogin(){
    document.getElementById('login-form').style.display = 'block';
    document.getElementById('register-form').style.display = 'none';
    // Réinitialiser les messages d'erreur
    document.getElementById('register-error')?.remove();
    document.getElementById('login-error')?.remove();
}
</script>
</head>
<body>
<a class="back-btn" href="index.php"><i class="fas fa-arrow-left"></i> Retour</a>

<div class="container">
    <!-- Message de succès après inscription (s'affiche au-dessus du formulaire de connexion) -->
    <?php if(!empty($register_success_message) && $show_login): ?>
        <div class="success"><?php echo $register_success_message; ?></div>
    <?php endif; ?>
    
    <!-- FORMULAIRE DE CONNEXION -->
    <form id="login-form" method="post" style="display: none;">
        <h2>Connexion</h2>
        <?php if(isset($login_error)): ?>
            <div class="error" id="login-error"><?php echo $login_error; ?></div>
        <?php endif; ?>
        <input type="email" name="email" placeholder="Email" required value="<?php echo isset($_POST['email']) && isset($login_error) ? htmlspecialchars($_POST['email']) : ''; ?>">
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        <button type="submit" name="login">Se connecter</button>
        <p class="toggle" onclick="showRegister()">Pas encore inscrit ? Créez un compte</p>
    </form>

    <!-- FORMULAIRE D'INSCRIPTION -->
    <form id="register-form" method="post" style="display: none;">
        <h2>Inscription</h2>
        <?php if(isset($register_error)): ?>
            <div class="error" id="register-error"><?php echo $register_error; ?></div>
        <?php endif; ?>
        <input type="text" name="nom" placeholder="Nom" required value="<?php echo isset($_POST['nom']) && isset($register_error) ? htmlspecialchars($_POST['nom']) : ''; ?>">
        <input type="text" name="prenom" placeholder="Prénom" required value="<?php echo isset($_POST['prenom']) && isset($register_error) ? htmlspecialchars($_POST['prenom']) : ''; ?>">
        <input type="email" name="email" placeholder="Email" required value="<?php echo isset($_POST['email']) && isset($register_error) ? htmlspecialchars($_POST['email']) : ''; ?>">
        <input type="password" name="mot_de_passe" placeholder="Mot de passe (6 caractères minimum)" required minlength="6">
        <button type="submit" name="register">S'inscrire</button>
        <p class="toggle" onclick="showLogin()">Déjà inscrit ? Connectez-vous</p>
    </form>
</div>

</body>
</html>
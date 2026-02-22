<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

require_once "config/db.php";
if($conn->connect_error) die("Erreur de connexion : ".$conn->connect_error);

// Récupérer l'ID de l'agence depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$section = isset($_GET['section']) ? $_GET['section'] : 'services';

// Récupérer les informations de l'agence
$agence = null;
if($id > 0){
    $stmt = $conn->prepare("SELECT * FROM agence WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $agence = $result->fetch_assoc();
    }
    $stmt->close();
}

// Si l'agence n'existe pas, rediriger
if(!$agence){
    header("Location: dashboard.php?section=$section&message=Agence non trouvée&message_type=error");
    exit;
}

// Traitement du formulaire de modification
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nom_agence = trim($_POST['nom_agence']);
    $ville = trim($_POST['ville']);
    $adresse = trim($_POST['adresse']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    
    // Validation
    $errors = [];
    
    if(empty($nom_agence)){
        $errors[] = "Le nom de l'agence est requis";
    }
    
    if(empty($ville)){
        $errors[] = "La ville est requise";
    }
    
    if(empty($adresse)){
        $errors[] = "L'adresse est requise";
    }
    
    if(empty($telephone)){
        $errors[] = "Le téléphone est requis";
    } elseif(!preg_match('/^[0-9+\-\s]+$/', $telephone)){
        $errors[] = "Format de téléphone invalide";
    }
    
    if(empty($email)){
        $errors[] = "L'email est requis";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Format d'email invalide";
    }
    
    // Si pas d'erreurs, mettre à jour
    if(empty($errors)){
        $stmt = $conn->prepare("UPDATE agence SET nom_agence = ?, ville = ?, adresse = ?, telephone = ?, email = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nom_agence, $ville, $adresse, $telephone, $email, $id);
        
        if($stmt->execute()){
            $message = "Agence modifiée avec succès";
            $message_type = "success";
            
            // Recharger les données mises à jour
            $stmt = $conn->prepare("SELECT * FROM agence WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $agence = $result->fetch_assoc();
            $stmt->close();
        } else {
            $message = "Erreur lors de la modification : " . $conn->error;
            $message_type = "error";
        }
    } else {
        $message = implode("<br>", $errors);
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Agence</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
        body { background:#f4f4f4; padding:20px; }
        .container { max-width:800px; margin:0 auto; background:white; padding:30px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
        h1 { color:#4361ee; margin-bottom:20px; border-bottom:2px solid #4361ee; padding-bottom:10px; }
        .alert { padding:12px; margin-bottom:20px; border-radius:5px; }
        .alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert.error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .form-group { margin-bottom:20px; }
        label { display:block; margin-bottom:8px; font-weight:600; color:#333; }
        input[type="text"],
        input[type="email"] {
            width:100%;
            padding:10px;
            border:1px solid #ddd;
            border-radius:5px;
            font-size:16px;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color:#4361ee;
            outline:none;
            box-shadow:0 0 0 3px rgba(67,97,238,0.2);
        }
        .btn-group { display:flex; gap:10px; margin-top:30px; }
        .btn {
            padding:10px 20px;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            transition:0.3s;
            text-decoration:none;
            display:inline-block;
            text-align:center;
        }
        .btn-primary {
            background:#06d6a0;
            color:white;
        }
        .btn-primary:hover {
            background:#05c48f;
        }
        .btn-secondary {
            background:#6c757d;
            color:white;
        }
        .btn-secondary:hover {
            background:#5a6268;
        }
        .btn-cancel {
            background:#f72585;
            color:white;
        }
        .btn-cancel:hover {
            background:#e01e75;
        }
        .required { color:#f72585; }
        .back-link { margin-bottom:20px; display:inline-block; }
        .back-link a {
            color:#4361ee;
            text-decoration:none;
            font-weight:600;
        }
        .back-link a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-link">
            <a href="dashboard.php?section=<?= $section ?>">
                <i class="fas fa-arrow-left"></i> Retour au tableau de bord
            </a>
        </div>
        
        <h1>Modifier l'Agence</h1>
        
        <?php if(isset($message)): ?>
            <div class="alert <?= $message_type ?>">
                <?= $message ?>
                <button onclick="this.parentElement.style.display='none'" style="float:right; background:none; border:none; cursor:pointer;">×</button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nom_agence">Nom de l'agence <span class="required">*</span></label>
                <input type="text" id="nom_agence" name="nom_agence" 
                       value="<?= htmlspecialchars($agence['nom_agence']) ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="ville">Ville <span class="required">*</span></label>
                <input type="text" id="ville" name="ville" 
                       value="<?= htmlspecialchars($agence['ville']) ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="adresse">Adresse <span class="required">*</span></label>
                <input type="text" id="adresse" name="adresse" 
                       value="<?= htmlspecialchars($agence['adresse']) ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="telephone">Téléphone <span class="required">*</span></label>
                <input type="text" id="telephone" name="telephone" 
                       value="<?= htmlspecialchars($agence['telephone']) ?>" 
                       required
                       pattern="[0-9+\-\s]+"
                       title="Format : 0612345678, +241 01 23 45 67, etc.">
                <small style="color:#666; font-size:0.9rem;">Format : 0612345678, +241 01 23 45 67, etc.</small>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" 
                       value="<?= htmlspecialchars($agence['email']) ?>" 
                       required>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
                
                <a href="dashboard.php?section=<?= $section ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
                
                <a href="delete_agence.php?id=<?= $id ?>&section=<?= $section ?>" 
                   class="btn btn-cancel"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette agence ? Cette action est irréversible.');">
                    <i class="fas fa-trash"></i> Supprimer
                </a>
            </div>
        </form>
    </div>
    
    <script>
        // Auto-hide message after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.querySelector('.alert');
            if(alert) {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        if(alert.parentElement) {
                            alert.remove();
                        }
                    }, 300);
                }, 5000);
            }
            
            // Form validation
            const form = document.querySelector('form');
            if(form) {
                form.addEventListener('submit', function(e) {
                    const telephone = document.getElementById('telephone').value;
                    const email = document.getElementById('email').value;
                    
                    // Validate telephone format
                    if(!/^[0-9+\-\s]+$/.test(telephone)) {
                        e.preventDefault();
                        alert('Format de téléphone invalide. Utilisez uniquement des chiffres, +, - et espaces.');
                        return false;
                    }
                    
                    // Validate email format
                    if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
                        e.preventDefault();
                        alert('Format d\'email invalide.');
                        return false;
                    }
                });
            }
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
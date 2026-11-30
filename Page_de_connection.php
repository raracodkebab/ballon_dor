<?php
session_start();
require 'connexion_base_de_donnee.php';

$error = "";

// TRAITEMENT DE LA CONNEXION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['login_email']);
    $motdepasse = $_POST['login_password'];

    $stmt = $pdo->prepare("SELECT utilisateur_id, nom, prenom, mot_de_passe, role FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($motdepasse, $user['mot_de_passe'])) {
        // Stocker en session
        $_SESSION['utilisateur_id'] = $user['utilisateur_id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: site_apres_connecter.php");
            exit;
        }
        if ($user['role'] === 'user') {
        header("Location: site_apres_connecter.php");
        exit;
    } 
    if ($user['role'] === 'journaliste') {
        header("Location: site_apres_connecter.php");
        exit;
    }
    if ($user['role'] === 'media' || $user['role'] === 'auteur') {
        header("Location: site_apres_connecter.php");
        exit;
    }
    }
    else {
        $error = "Adresse e-mail ou mot de passe incorrect.";
    }
}

// TRAITEMENT DE L'INSCRIPTION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $nom = trim($_POST['register_nom']);
    $prenom = trim($_POST['register_prenom']);
    $email = trim($_POST['register_email']);
    $motdepasse = $_POST['register_password'];

    $stmt = $pdo->prepare("SELECT 1 FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = "Cette adresse e-mail est déjà utilisée.";
    } else {
        $hashedPassword = password_hash($motdepasse, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role, date_creation, status) VALUES (?, ?, ?, ?, 'user', ?, 'actif')");
        $stmt->execute([$nom, $prenom, $email, $hashedPassword, date('Y-m-d')]);

        $_SESSION['utilisateur_id'] = $pdo->lastInsertId();
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;

        header("Location: site_apres_connecter.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Accueil</title>
</head>
<body>
    <main>
        <section class="login-section">
            <h2>Veuillez vous connecter ou vous inscrire</h2>
            <a href="main.php">
            <button>
                Retour à l'accueil
            </button>
            </a>
                <div class="encadre">
                    <h2>Connexion</h2>
                    <form method="post" class="login-form">
                        <input type="hidden" name="action" value="login">
                        <h3>Adresse e-mail :</h3>
                        <input type="email" id="login-email" name="login_email" placeholder="Ex: dupont@mail.fr" required autocomplete="email">
                        <h3>Mot de passe :</h3>
                        <input type="password" id="login-password" name="login_password" placeholder="••••••••" required autocomplete="current-password">
                        <button type="submit">Se connecter</button>
                    </form>
                </div>

                <div class="encadre">
                    <h2>Inscription</h2>
                    <form method="post" class="login-form">
                        <input type="hidden" name="action" value="register">
                        <h3>Nom</h3>
                        <input type="text" id="register-nom" name="register_nom" placeholder="Ex: Dupont" required autocomplete="family-name">

                       <h3>Prénom</h3>
                        <input type="text" id="register-prenom" name="register_prenom" placeholder="Ex: Jean" required autocomplete="given-name">

                        <h3>Adresse e-mail :</h3>
                        <input type="email" id="register-email" name="register_email" placeholder="Ex: dupont@mail.fr" required autocomplete="email">

                            <h3>Mot de passe :</h3>
                        <input type="password" id="register-password" name="register_password" placeholder="••••••••" required autocomplete="new-password">
                        <button type="submit">S'inscrire</button>
                    </form>
                </div>
        </section>
    </main>
</body>
</html>

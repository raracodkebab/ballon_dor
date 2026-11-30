<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connecter.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date_fin = $_POST['date_fin'];
    
    $date_creation = date('Y-m-d H:i:s');
    
    $etat = 'en_attente';

    $sql = "INSERT INTO sondage (titre, description, date_creation, date_fin, etat) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $description, $date_creation, $date_fin, $etat]);

    header("Location: admin_sondage.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Scrutin</title>
    <link rel="stylesheet" href="index.css">
    <style>
                /* Menu hamburger */
        #menu-toggle { display: none; }
        .menu-icon {
            font-size: 2rem;
            color: #cfbe4d;
            cursor: pointer;
            padding: 10px 20px;
            display: inline-block;
        }
        .menu {
            display: none;
            flex-direction: column;
            background-color: #000;
            position: absolute;
            top: 60px;
            left: 0;
            width: 100%;
            z-index: 1000;
        }
        .menu a {
            color: #cfbe4d;
            padding: 15px;
            text-decoration: none;
            border-bottom: 1px solid #333;
            font-family: "Raleway", sans-serif;
        }
        .menu label.close {
            text-align: right;
            padding: 10px 20px;
            font-size: 1.5rem;
            color: #cfbe4d;
            cursor: pointer;
        }
        #menu-toggle:checked ~ .menu {
            display: flex;
        }
        h1 {
            text-align: center;
            color: #cfbe4d;
            margin-top: 40px;
        }
       label.menu-icon {
    color: #cfbe4d;
    font-weight: 400; 
}
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: #f9f9f9; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        label { font-weight: bold; margin-top: 10px; display: block; color: #000;}
        button[type="submit"] { background-color: #d4af37; color: black; border: none; cursor: pointer; font-size: 1.1em; padding: 10px; width: 100%; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.webp" alt="Logo"></div>
        <div class="titre"><h1>Nouveau Scrutin</h1></div>
        <div class="header_button"><a href="admin_sondage.php"><button>ANNULER</button></a></div>
    </header>
<div class="header-separator"></div>
        <input type="checkbox" id="menu-toggle">
<label for="menu-toggle" class="menu-icon">☰ Menu</label>
<nav class="menu">
    <label for="menu-toggle" class="close">✕</label>
      
        <a href="admin.php">Gestion des utilisateurs</a>
        <a href="ajouter_joueurs.php">Gestion des joueurs</a>
        <a href="admin_sondage.php">Gestion des sondages</a>
        <a href="admin_articles.php">Gestion des articles</a>
        <a href="creer_sondage.php">Cree un sondage</a>
        <a href="vote.php">Cree un vote</a>
        <a href="deconnexion.php">Se déconnecter</a>
</nav>
    <div class="form-container">
        <form method="POST">
            <label>Titre du vote</label>
            <input type="text" name="titre" required placeholder="Ex: Ballon d'Or 2024">

            <label>Description courte</label>
            <textarea name="description" rows="3" placeholder="Ex: Élection du meilleur joueur de la saison..."></textarea>

            <label>Date et Heure de fin prévue</label>
            <input type="datetime-local" name="date_fin" required>

            <button type="submit">CRÉER LE SCRUTIN</button>
        </form>
    </div>
</body>
</html>
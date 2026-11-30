<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connection.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $nationalite = $_POST['nationalite'];
    $date_naissance = $_POST['date_naissance'];
    $poste = $_POST['poste'];
    $club = $_POST['club'];
    $numero_licence = $_POST['numero_licence'];

    $dateN = new DateTime($date_naissance);
    $aujourdhui = new DateTime();
    $age = $aujourdhui->diff($dateN)->y;

    $sql = "INSERT INTO joueur (nom, prenom, nationalite, date_naissance, poste, age, numero_licence, club) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    
    if($stmt->execute([$nom, $prenom, $nationalite, $date_naissance, $poste, $age, $numero_licence, $club])) {
        header("Location: admin_joueurs.php");
        exit();
    } else {
        $message = "Erreur lors de l'ajout.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Joueur</title>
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
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        label { font-weight: bold; margin-top: 10px; display: block; color: #000; }
        button[type="submit"] { background-color: #d4af37; color: black; border: none; cursor: pointer; font-size: 1.1em; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.webp" alt="Logo"></div>
        <div class="titre"><h1>Ajouter un Candidat</h1></div>
        <div class="header_button"><a href="admin_joueurs.php"><button>ANNULER</button></a></div>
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
        <?php if($message): ?><p style="color:red"><?= $message ?></p><?php endif; ?>

        <form method="POST">
            <label>Prénom</label>
            <input type="text" name="prenom" required placeholder="Ex: Kylian">

            <label>Nom</label>
            <input type="text" name="nom" required placeholder="Ex: Mbappé">

            <label>Club Actuel</label>
            <input type="text" name="club" required placeholder="Ex: Real Madrid">

            <label>Nationalité</label>
            <input type="text" name="nationalite" required placeholder="Ex: France">

            <label>Date de Naissance</label>
            <input type="date" name="date_naissance" required>

            <label>Poste</label>
            <select name="poste">
                <option value="Attaquant">Attaquant</option>
                <option value="Milieu">Milieu</option>
                <option value="Défenseur">Défenseur</option>
                <option value="Gardien">Gardien</option>
            </select>

            <label>Numéro de Licence (ID FIFA/UEFA)</label>
            <input type="text" name="numero_licence" required placeholder="Ex: 123456789">

            <button type="submit">ENREGISTRER LE JOUEUR</button>
        </form>
    </div>
</body>
</html>
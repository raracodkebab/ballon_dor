<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['utilisateur_id'])) { header('Location: index.php'); exit; }

$uid = (int)$_SESSION['utilisateur_id'];
$stmt = $pdo->prepare("
    SELECT utilisateur_id, nom, prenom, email, role, date_creation, status
    FROM utilisateur
    WHERE utilisateur_id = ?
");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) { header('Location: main.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Compte</title>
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
        .card { background:#000; color:#cfbe4d; border:1px solid #cfbe4d; border-radius:8px; padding:16px; margin:30px auto; max-width:700px; }
        .row { display:flex; justify-content:space-between; margin-bottom:8px; }
        .label { color:#d4af37; }
    </style>
</head>
<body>
    <h1 style="text-align:center;color:#cfbe4d;">Mon compte</h1>
  <input type="checkbox" id="menu-toggle">
<label for="menu-toggle" class="menu-icon">☰ Menu</label>
<nav class="menu">
    <label for="menu-toggle" class="close">✕</label>
    <a href="mon_compte.php">Mon compte</a>
        <a href="statistique_joueur_utilisateur.php">Statistiques joueur</a>
        <a href="joueurs.php">Profils des joueurs</a>
        <a href="discussion.php">Interaction publique</a>
        <a href="changer_type_utilisateur.php">Changement de statut du compte</a>
        <a href="sondages.php">Sondages</a>
        <a href="deconnexion.php">Se déconnecter</a>
        <a href="site_apres_connecter.php">Retour au menu</a>
</nav>
            
    
     <div class="header-separator"></div>
    <div class="card">
        <div class="row"><span class="label">Nom:</span><span><?= htmlspecialchars($user['nom']) ?></span></div>
        <div class="row"><span class="label">Prénom:</span><span><?= htmlspecialchars($user['prenom']) ?></span></div>
        <div class="row"><span class="label">E-mail:</span><span><?= htmlspecialchars($user['email']) ?></span></div>
        <div class="row"><span class="label">Rôle:</span><span><?= htmlspecialchars($user['role']) ?></span></div>
        <div class="row"><span class="label">Créé le:</span><span><?= htmlspecialchars($user['date_creation']) ?></span></div>
        <div class="row"><span class="label">Statut:</span><span><?= htmlspecialchars($user['status']) ?></span></div>
    </div>
</body>
</html>
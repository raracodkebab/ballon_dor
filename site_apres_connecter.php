<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion_utilisateur.php");
    exit;
}

$role = $_SESSION['role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Ballon d'Or</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">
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
        

    </style>
</head>
<body>
<header>
    <div class="logo"><img src="logo.webp" alt="Logo"></div>
    <div class="titre"><h1>Élection du Ballon d'Or</h1></div>
    <div class="header_button">
        <div class="user-info">
            <<h2>Bienvenue <br> <?= htmlspecialchars($_SESSION['prenom']) ?></h2>
        </div>
    </div>
</header>

<input type="checkbox" id="menu-toggle">
<label for="menu-toggle" class="menu-icon">☰ Menu</label>
<nav class="menu">
    <label for="menu-toggle" class="close">✕</label>
    
    <!-- Liens conditionnels selon le rôle -->
    <?php if ($role === 'user'): ?>
        <a href="mon_compte.php">Mon compte</a>
        <a href="statistique_joueur_utilisateur.php">Statistiques joueur</a>
        <a href="joueurs.php">Profils des joueurs</a>
        <a href="discussion.php">Interaction publique</a>
        <a href="changer_type_utilisateur.php">Changement de statut du compte</a>
    <?php elseif ($role === 'admin'): ?>
        <a href="mon_compte.php">Mon compte</a>
        <a href="admin.php">Gestion des utilisateurs</a>
        <a href="ajouter_joueurs.php">Gestion des joueurs</a>
        <a href="admin_sondage.php">Gestion des sondages</a>
        <a href="admin_articles.php">Gestion des articles</a>
        <a href="creer_sondage.php">Cree un sondage</a>
        <a href="vote.php">Cree un vote</a>
        <a href="discussion.php">Interaction publique</a>
        <a href="changer_type_utilisateur.php">Changement de statut du compte</a>
    <?php elseif ($role === 'journaliste'): ?>
        <a href="mon_compte.php">Mon compte</a>
        <a href="vote.php">Voter pour le Ballon d'Or</a>
        <a href="mes_articles.php">Mes articles</a>
        <a href="discussion.php">Discussion publique</a>
        <a href="changer_type_utilisateur.php">Changement de statut du compte</a>
        <?php elseif ($role === 'media'|| $role === 'auteur'): ?>
        <a href="mon_compte.php">Mon compte</a>
        <a href="mes_articles.php">Mes articles</a>
        <a href="discussion.php">Discussion publique</a>
        <a href="changer_type_utilisateur.php">Changement de statut du compte</a>

    <?php endif; ?>

    <a href="deconnexion.php">Se déconnecter</a>
</nav>

<main>
    <h1>
        <?php
        if ($role === 'user') {
            echo "Bienvenue dans l’espace utilisateur";
        } elseif ($role === 'admin') {
            echo "Espace Administration";
        } elseif ($role === 'journaliste') {
            echo "Espace Journaliste";        } 
            elseif ($role === 'media' || $role === 'auteur') {
            echo "Espace Média";        } 
            else {
            echo " ";
        }
        ?>
    </h1>
   <div class="img_ballon">
            <img src="ballon_or.png" usemap="#image-map">
            <map name="image-map">
                <area target="_self" alt="centre" title="Classement" href="Classement_Ballon_Dor.php" class="zone-cliquable"
                    coords="280,150,317,208,280,269,216,269,178,210,215,151,233,150" shape="poly">
                <area target="_self" alt="haut" title="A_propos" href="https://fr.wikipedia.org/wiki/Ballon_d%27or"
                    coords="215,146,279,145,299,105,254,78,201,108" shape="poly">
                <area target="_self" alt="haut_gauche" title="Articles" href="mes_articles.php"
                    coords="197,109,153,115,121,165,130,208,176,207,212,149" shape="poly">
                <area target="_self" alt="haut_droite" title="Statistiques" href="statistique_joueur_utilisateur.php"
                    coords="300,107,349,112,373,134,388,162,383,190,376,209,321,206,283,149,287,137" shape="poly">
                <area target="_self" alt="bas_gauche" title="Sondage" href="sondages.php"
                    coords="130,211,176,212,213,270,199,309,170,310,149,292,129,267,126,242" shape="poly">
                <area target="_self" alt="bas" title="Présentation" href="#balise_presentation"
                    coords="215,273,279,274,302,313,260,337,246,336,227,328,201,311" shape="poly">
                <area target="_self" alt="bas_droite" title="Contacte" href="#balise_contacte"
                    coords="320,213,283,270,304,312,336,313,380,269,382,247,375,214" shape="poly">
            </map>
        </div>

    <div class="presentation">
        <balise id="balise_presentation"></balise>
        <h2>Présentation de notre projet :</h2>
     <p>Bienvenue sur la plateforme de référence dédiée au scrutin du Ballon d'Or, le point de rencontre entre le
                prestige du trophée et la rigueur de l'analyse. Notre site a été conçu pour bâtir un pont inédit entre
                le jury officiel et la communauté mondiale, garantissant que chaque décision soit non seulement
                enregistrée, mais aussi comprise.</p>

            <p>Pour désigner le meilleur joueur du monde, nous nous appuyons sur l'exigence du vote par classement. Loin
                d'un choix unique et simpliste, ce système demande à chaque juré de composer un Top 5 hiérarchisé,
                attribuant des points dégressifs à chaque position. Cette méthode éprouvée permet de récompenser la
                régularité autant que l'excellence pure, offrant ainsi le verdict le plus juste possible.</p>

            <p>Cette interface joue donc un double rôle essentiel. Elle sert d'abord d'outil sécurisé pour les
                journalistes accrédités, leur permettant de soumettre leur classement en toute confidentialité. Dans un
                second temps, elle s'ouvre aux passionnés en offrant une transparence totale sur les résultats : chacun
                peut consulter le détail des votes, analyser la répartition des points et comprendre comment l'histoire
                s'est écrite. Car si le football appartient à tous, la décision finale reste le privilège des experts.
            </p>
    </div>
</main>

<div class="footer-separator"></div>
<footer>
    <balise id="balise_contacte"></balise>
    <h2>Projet réalisé par :</h2>
    <div class="footer_noms">
        <div><p>Robin BIGET</p><p>Mail : robin.biget6@etu.univ-lorraine.fr</p></div>
        <div><p>Noé-Yann CHAFFARD-KOWALEWSKI</p><p>Mail : noe-yann.chaffard-kowalewski6@etu.univ-lorraine.fr</p></div>
        <div><p>Rayane ABABSA</p><p>Mail : rayane.ababsa8@etu.univ-lorraine.fr</p></div>
    </div>
</footer>
</body>
</html>
<?php
session_start();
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
                <a href="Page_de_connection.php"><button>SE CONNECTER</button></a>
        </div>
    </header>

<!-- Bouton hamburger -->
<input type="checkbox" id="menu-toggle">
<label for="menu-toggle" class="menu-icon">☰ Menu</label>

<!-- Menu -->
<nav class="menu">
    <label for="menu-toggle" class="close">✕</label>

    <!-- Liens généraux accessibles à tous -->
    <a href="Page_de_connection.php">Se connecter</a>
    <a href="https://fr.wikipedia.org/wiki/Ballon_d%27or">À propos</a>
    <a href="articles.php">Articles</a>
    <a href="Classement_Ballon_Dor.html">Classement</a>
    <a href="statistiques.php">Statistiques</a>
    <a href="sondages.php">Sondages</a>
    <a href="#balise_presentation">Présentation</a>
    <a href="#balise_contacte">Contact</a>
    <!-- Déconnexion -->
   
</nav>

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
<balise id="balise_contacte"></balise>
<footer>
    <h2>Projet réalisé par :</h2>
    <div class="footer_noms">
        <div><p>Robin BIGET</p><p>Mail : robin.biget6@etu.univ-lorraine.fr</p></div>
        <div><p>Noé-Yann CHAFFARD-KOWALEWSKI</p><p>Mail : noe-yann.chaffard-kowalewski6@etu.univ-lorraine.fr</p></div>
        <div><p>Rayane ABABSA</p><p>Mail : rayane.ababsa8@etu.univ-lorraine.fr</p></div>
    </div>
</footer>
</body>
</html>
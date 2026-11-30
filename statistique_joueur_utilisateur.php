<?php
session_start();
require 'connexion_base_de_donnee.php';

// Récupérer les stats des joueurs
$stmt = $pdo->query("
    SELECT j.joueur_id, j.nom, j.prenom, j.club, p.nb_buts, p.passes_decisives, p.note_moyenne
    FROM joueur j
    JOIN performance p ON j.joueur_id = p.joueur_id
    ORDER BY p.nb_buts DESC
");
$stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques des joueurs</title>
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
        table { width:90%; margin:20px auto; border-collapse:collapse; }
        th, td { border:1px solid #cfbe4d; padding:10px; text-align:center; color:#cfbe4d; }
        th { background:#000; color:#d4af37; font-family:"Raleway",sans-serif; }
        h1 { text-align:center; color:#cfbe4d; margin-top:30px; }
        h3{ color : white}
    </style>
    <div class="logo"><img src="logo.webp" alt="Logo"></div>
  <input type="checkbox" id="menu-toggle">
<label for="menu-toggle" class="menu-icon">☰ Menu</label>

<!-- Menu -->
<nav class="menu">
        <label for="menu-toggle" class="close">✕</label>
        <a href="Page_de_connection.php">Se connecter</a>
        <a href="statistique_joueur_utilisateur.php">consulter les statistiques</a>
        <h3>Veuillez vous connecter ou cree un compte pour avoir acces à plus d'informations.</h3>
    </nav>
     <h1>Statistiques des joueurs</h1>
    <div class="header-separator"></div>
</head>
<body>
   
    <!-- Tableau fusionné G/A -->
    <h2 style="text-align:center;color:#d4af37;">Tableau G/A (Buts + Passes décisives)</h2>
    <table>
        <tr>
            <th>Joueur</th>
            <th>Club</th>
            <th>Buts</th>
            <th>Passes décisives</th>
            <th>G/A (Total)</th>
        </tr>
        <?php foreach ($stats as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?></td>
                <td><?= htmlspecialchars($s['club']) ?></td>
                <td><?= (int)$s['nb_buts'] ?></td>
                <td><?= (int)$s['passes_decisives'] ?></td>
                <td><?= (int)$s['nb_buts'] + (int)$s['passes_decisives'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Tableau détaillé -->
    <h2 style="text-align:center;color:#d4af37;">Tableau détaillé (Buts, Passes, Note moyenne)</h2>
    <table>
        <tr>
            <th>Joueur</th>
            <th>Club</th>
            <th>Buts</th>
            <th>Passes décisives</th>
            <th>Note moyenne</th>
        </tr>
        <?php foreach ($stats as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?></td>
                <td><?= htmlspecialchars($s['club']) ?></td>
                <td><?= (int)$s['nb_buts'] ?></td>
                <td><?= (int)$s['passes_decisives'] ?></td>
                <td><?= htmlspecialchars($s['note_moyenne']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

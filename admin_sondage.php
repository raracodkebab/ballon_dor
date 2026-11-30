<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connection.php");
    exit();
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'ouvrir') {
        $stmt = $pdo->prepare("UPDATE sondage SET etat = 'ouvert' WHERE sondage_id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'clore') {
        $stmt = $pdo->prepare("UPDATE sondage SET etat = 'clos' WHERE sondage_id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'supprimer') {
        $stmt = $pdo->prepare("DELETE FROM sondage WHERE sondage_id = ?");
        $stmt->execute([$id]);
    }
    header("Location: admin_sondage.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM sondage ORDER BY date_creation DESC");
$sondages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Scrutins</title>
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

        .admin-container { padding: 20px; max-width: 1200px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #d4af37; color: black; }
        
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-weight: bold; font-size: 0.9em; }
        .bg-attente { background-color: #f39c12; }
        .bg-ouvert { background-color: #2ecc71; }
        .bg-clos { background-color: #e74c3c; }

        .btn-action { text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 0.8em; margin-right: 5px; color: white; display: inline-block; }
        .btn-open { background-color: #2ecc71; }
        .btn-close { background-color: #34495e; }
        .btn-del { background-color: #c0392b; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="logo.webp" alt="Logo"></div>
        <div class="titre"><h1>Administration : Scrutins</h1></div>
        <div class="header_button">
            <a href="admin.php"><button>RETOUR DASHBOARD</button></a>
        </div>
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
    <div class="admin-container">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Liste des Scrutins</h2>
            <a href="creer_sondage.php">
                <button style="background-color: #2ecc71; color: white; padding: 10px 20px; font-size:1em; cursor:pointer; border:none;">
                    + CRÉER UN NOUVEAU VOTE
                </button>
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Dates</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sondages as $s): ?>
                <tr>
                    <td><?= $s['sondage_id'] ?></td>
                    <td>
                        <strong><?= htmlspecialchars($s['titre']) ?></strong><br>
                        <small><?= htmlspecialchars($s['description']) ?></small>
                    </td>
                    <td>
                        Du : <?= $s['date_creation'] ?><br>
                        Au : <?= $s['date_fin'] ?>
                    </td>
                    <td>
                        <?php if($s['etat'] == 'ouvert'): ?>
                            <span class="badge bg-ouvert">OUVERT</span>
                        <?php elseif($s['etat'] == 'clos'): ?>
                            <span class="badge bg-clos">CLOS</span>
                        <?php else: ?>
                            <span class="badge bg-attente">EN ATTENTE</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($s['etat'] != 'ouvert' && $s['etat'] != 'clos'): ?>
                            <a href="?action=ouvrir&id=<?= $s['sondage_id'] ?>" class="btn-action btn-open">Ouvrir le vote</a>
                        <?php endif; ?>

                        <?php if($s['etat'] == 'ouvert'): ?>
                            <a href="?action=clore&id=<?= $s['sondage_id'] ?>" class="btn-action btn-close" onclick="return confirm('Attention, cela va empêcher tout nouveau vote. Continuer ?')">Clôturer</a>
                        <?php endif; ?>

                        <a href="?action=supprimer&id=<?= $s['sondage_id'] ?>" class="btn-action btn-del" onclick="return confirm('Supprimer définitivement ce scrutin ?')">X</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connection.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM joueur ORDER BY nom ASC");
$joueurs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Joueurs - Admin</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .admin-container { padding: 20px; max-width: 1200px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #d4af37; color: black; }
        .btn-add { background-color: #2ecc71; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-delete { background-color: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>

    <header>
        <div class="logo"><img src="logo.webp" alt="Logo" style="height:50px;"></div>
        <div class="titre"><h1>Administration : Joueurs</h1></div>
        <div class="header_button">
            <a href="admin.php"><button>RETOUR DASHBOARD</button></a>
        </div>
    </header>

    <div class="header-separator"></div>

    <div class="admin-container">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Liste des Candidats (<?= count($joueurs) ?>)</h2>
            <a href="ajouter_joueur.php" class="btn-add">+ AJOUTER UN JOUEUR</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Club</th>
                    <th>Poste</th>
                    <th>Nationalité</th>
                    <th>Âge</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($joueurs as $joueur): ?>
                <tr>
                    <td><?= htmlspecialchars($joueur['nom']) ?></td>
                    <td><?= htmlspecialchars($joueur['prenom']) ?></td>
                    <td><?= htmlspecialchars($joueur['club']) ?></td>
                    <td><?= htmlspecialchars($joueur['poste']) ?></td>
                    <td><?= htmlspecialchars($joueur['nationalite']) ?></td>
                    <td><?= htmlspecialchars($joueur['age']) ?> ans</td>
                    <td>
                        <a href="#" class="btn-delete" onclick="return confirm('Supprimer ce joueur ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
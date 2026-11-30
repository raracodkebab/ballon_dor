<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: main.php');
    exit;
}

// Requête sans numero_licence
$stmt = $pdo->query("
    SELECT joueur_id, nom, prenom, nationalite, date_naissance, poste, age, club
    FROM joueur
");
$joueurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profils des joueurs</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
            width: 90%;
            max-width: 1000px;
            margin: 20px auto;
        }
        .card {
            background: #000;
            color: #cfbe4d;
            border: 1px solid #cfbe4d;
            border-radius: 8px;
            padding: 12px;
        }
        .name {
            font-family: "Raleway", sans-serif;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .meta {
            color: #d4af37;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;color:#cfbe4d;">Profils des joueurs</h1>
    <div style="text-align:left;"> <a href="site_apres_connecter.php"><button>Retour au menu</button></a></div>
     <div class="header-separator"></div>

    <?php if (!$joueurs): ?>
        <div class="card" style="max-width:700px;margin:20px auto;">Aucun joueur enregistré.</div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($joueurs as $j): ?>
                <div class="card">
                    <div class="name"><?= htmlspecialchars($j['prenom'] . ' ' . $j['nom']) ?></div>
                    <div class="meta"><?= htmlspecialchars($j['poste']) ?> — <?= htmlspecialchars($j['club']) ?></div>
                    <div class="meta">Nationalité : <?= htmlspecialchars($j['nationalite']) ?></div>
                    <div class="meta">Âge : <?= (int)$j['age'] ?> ans</div>
                    <div class="meta">Né le : <?= htmlspecialchars($j['date_naissance']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>

<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_id'] === null) {
    header('Location: Page_de_connection.php'); exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'vote') {
    $sondage_id = (int)$_POST['sondage_id'];
    $choix = (int)$_POST['choix']; // 1=Oui, 2=Non
    $uid = $_SESSION['utilisateur_id'];

    // Vérifier si déjà voté
    $stmt = $pdo->prepare("SELECT 1 FROM reponse_sondage WHERE id_utilisateur = ? AND id_sondage = ?");
    $stmt->execute([$uid, $sondage_id]);
    if ($stmt->fetch()) {
        $error = "Vous avez déjà voté à ce sondage.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO reponse_sondage (id_utilisateur, id_sondage, choix, utilisateur_utilisateur_id, sondage_sondage_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$uid, $sondage_id, $choix, $uid, $sondage_id]);
        $success = "Vote enregistré.";
    }
}

$sondages = $pdo->query("SELECT sondage_id, titre, description, date_fin, etat FROM sondage ORDER BY sondage_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sondages</title>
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
        h2,p{
            color: #ffffff;
        }
    </style>
    <input type="checkbox" id="menu-toggle">
    <label for="menu-toggle" class="menu-icon">☰ Menu</label>
    <nav class="menu">
        <label for="menu-toggle" class="close">✕</label>
        <a href="Page_de_connection.php">Se connecter</a>
        <a href="statistique_joueur_utilisateur.php">consulter les statistiques</a>
    </nav>
</head>
<body>
    <h1>Participer aux sondages</h1>
    <div class="header-separator"></div>
    <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>

    <?php foreach ($sondages as $s): ?>
        <div>
            <h2><?= htmlspecialchars($s['titre']) ?></h2>
            <p><?= htmlspecialchars($s['description']) ?></p>
            <?php if ($s['etat'] === 'ouvert'): ?>
                <form method="post">
                    <input type="hidden" name="action" value="vote">
                    <input type="hidden" name="sondage_id" value="<?= $s['sondage_id'] ?>">
                    <label><input type="radio" name="choix" value="1" required> Oui</label>
                    <label><input type="radio" name="choix" value="2"> Non</label>
                    <button type="submit">Voter</button>
                </form>
            <?php else: ?>
                <p>Sondage fermé.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>
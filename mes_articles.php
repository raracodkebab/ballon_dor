<?php
session_start();
require 'connexion_base_de_donnee.php';

$sql = "SELECT a.article_id, a.titre, a.contenu, a.date_publication, au.nom, au.prenom, au.media 
        FROM article a
        JOIN auteur au ON a.auteur_id = au.auteur_id
        ORDER BY a.date_publication DESC";

$articles = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['creer_article'])) {

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'media' && $_SESSION['role'] !== 'auteur') {
        header("Location: site_apres_connecter.php");
        exit;
    }

    if (!empty($_POST['titre']) && !empty($_POST['contenu'])) {
        try {
            $stmt = $pdo->prepare("CALL creer_article(?,?,?)");
            $stmt->execute([
            (int) $_SESSION['utilisateur_id'],trim($_POST['titre']),trim($_POST['contenu']),
            ]);
            $message = "Article créé avec succès.";
            header("Location: mes_articles.php");
            exit();
        } catch (PDOException $e) {
            $message = "Erreur lors de la création de l'article : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Articles</title>

    <style>
        .page-article {
            color: #ffffff;
            position: relative;
            min-height: calc(100vh - 100%);
        }

        button {
            background-color: #000;
            color: #cfbe4d;
            border: 2px solid #cfbe4d;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #cfbe4d;
            color: #000;
        }

        button:active {
            transform: scale(0.96);
        }

        .article-1 {
            max-width: 700px;
            margin: 30px auto;
            padding: 25px 30px;
            border: 2px solid #ffffff;
            border-radius: 12px;
            text-align: center;
            background-color: transparent;
        }

        .article-1 p {
            color: #b5b5b5;
            font-size: 16px;
            line-height: 1.6;
        }

        .ecrire-article {
            background-color: #000;
            color: #ffffff;
            border: 2px solid #ffffff;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }

        .ecrire-article:hover {
            background-color: #ffffff;
            color: #000;
        }

        .ecrire-article:active {
            transform: scale(0.96);
        }
    </style>
</head>

<body class="page-article">

<header>
    <div class="logo"><img src="logo.webp" height="50"></div>
    <h1>Articles</h1>
</header>

<div class="header-separator"></div>

<div class="container">

    <a href="site_apres_connecter.php"><button>Retour au menu</button></a>

    <?php if ($message): ?>
        <p class="success"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php foreach ($articles as $art): ?>
        <div class="article-1">
            <h2><?= htmlspecialchars($art['titre']) ?></h2>

            <p class="meta">
                Par <?= htmlspecialchars($art['prenom'] . ' ' . $art['nom']) ?>
                — <?= htmlspecialchars($art['media']) ?>
                | <?= htmlspecialchars($art['date_publication']) ?>
            </p>

            <p><?= nl2br(htmlspecialchars($art['contenu'])) ?></p>
        </div>
    <?php endforeach; ?>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] === 'media' || $_SESSION['role'] === 'auteur')): ?>
        <hr>
        <h2>Écrire un nouvel article</h2>

        <form method="post">
            <label for="titre">Titre :</label><br>
            <input type="text" id="titre" name="titre" required><br><br>

            <label for="contenu">Contenu :</label><br>
            <textarea id="contenu" name="contenu" rows="10" cols="50" required></textarea><br><br>

            <button class="ecrire-article" type="submit" name="creer_article">Publier l'article</button>
        </form>
    <?php endif; ?>

</div>

</body>
</html>

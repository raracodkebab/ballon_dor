<?php
session_start();
require 'connexion_base_de_donnee.php';

// 1. SÉCURITÉ : Vérification du rôle Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connection.php");
    exit();
}

// 2. TRAITEMENT DES ACTIONS (Validation / Refus)
if (isset($_GET['action_demande'], $_GET['type'], $_GET['id'])) {
    $type = $_GET['type'];
    $id_demande = (int)$_GET['id'];
    $action = $_GET['action_demande'];

    // Configuration des tables et des rôles cibles
    $config = [
        'journaliste' => ['table' => 'demande_journaliste', 'role' => 'journaliste'],
        'admin'       => ['table' => 'demande_admin', 'role' => 'admin'],
        'media'       => ['table' => 'demande_media', 'role' => 'media']
    ];

    if (isset($config[$type]) && in_array($action, ['valider', 'refuser'])) {
        $table = $config[$type]['table'];
        $nouveau_role = $config[$type]['role'];
        $statut = ($action === 'valider') ? 'validee' : 'refusee';

        try {
            $pdo->beginTransaction();

            // ÉTAPE 1 : Récupérer l'utilisateur_id lié à cette demande_id
            $stmt = $pdo->prepare("SELECT utilisateur_id FROM $table WHERE demande_id = ?");
            $stmt->execute([$id_demande]);
            $demande = $stmt->fetch();

            if ($demande) {
                $id_user = $demande['utilisateur_id'];

                // ÉTAPE 2 : Mettre à jour le statut de la demande
                $update = $pdo->prepare("UPDATE $table SET statut = ? , date_demande = NOW() WHERE demande_id = ?");
                $update->execute([$statut, $id_demande]);

                // ÉTAPE 3 : Si validé, changer le rôle dans la table utilisateur
                if ($action === 'valider') {
                    $updateRole = $pdo->prepare("UPDATE utilisateur SET role = ? WHERE utilisateur_id = ?");
                    $updateRole->execute([$nouveau_role, $id_user]);
                    if ($type === 'media') { // Vérifier si l'auteur existe déjà
                    $checkAuteur = $pdo->prepare("SELECT 1 FROM auteur WHERE utilisateur_id = ?"); 
                    $checkAuteur->execute([$id_user]); 
                    if (!$checkAuteur->fetch()) { // Récupérer les infos du média
                     $info = $pdo->prepare("SELECT nom, prenom, nom_media FROM demande_media WHERE demande_id = ?"); 
                     $info->execute([$id_demande]);
                      $media = $info->fetch(); 
                      // Créer l'auteur 
                      $insertAuteur = $pdo->prepare(" INSERT INTO auteur (utilisateur_id, nom, prenom, media) VALUES (?, ?, ?, ?) ");
                    $insertAuteur->execute([ $id_user, $media['nom'], $media['prenom'], $media['nom_media'] ]); } }
                    }

                $pdo->commit();
                header("Location: admin.php?msg=success");
                exit();
            }
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_msg = "Erreur : " . $e->getMessage();
        }
    }
}

// 3. RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE
$utilisateurs = $pdo->query("SELECT * FROM utilisateur")->fetchAll();

// Récupération des demandes en attente avec les emails
$demandesJournaliste = $pdo->query("SELECT dj.*, u.email FROM demande_journaliste dj JOIN utilisateur u ON dj.utilisateur_id = u.utilisateur_id WHERE dj.statut = 'en_attente'")->fetchAll();
$demandesAdmin = $pdo->query("SELECT da.*, u.email FROM demande_admin da JOIN utilisateur u ON da.utilisateur_id = u.utilisateur_id WHERE da.statut = 'en_attente'")->fetchAll();
$demandesMedia = $pdo->query("SELECT dm.*, u.email FROM demande_media dm JOIN utilisateur u ON dm.utilisateur_id = u.utilisateur_id WHERE dm.statut = 'en_attente'")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration - Ballon d'Or</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Conservation intégrale de votre CSS */
        #menu-toggle { display: none; }
        .menu-icon { font-size: 2rem; color: #cfbe4d; cursor: pointer; padding: 10px 20px; display: inline-block; }
        .menu { display: none; flex-direction: column; background-color: #000; position: absolute; top: 60px; left: 0; width: 100%; z-index: 1000; }
        .menu a { color: #cfbe4d; padding: 15px; text-decoration: none; border-bottom: 1px solid #333; font-family: "Raleway", sans-serif; }
        .menu label.close { text-align: right; padding: 10px 20px; font-size: 1.5rem; color: #cfbe4d; cursor: pointer; }
        #menu-toggle:checked ~ .menu { display: flex; }
        h1 { text-align: center; color: #cfbe4d; margin-top: 40px; }
        .admin-container { padding: 20px; max-width: 1000px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td {border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #d4af37; color: black; }
        .btn-action { text-decoration: none; padding: 5px 10px; color: white; border-radius: 4px; font-size: 0.9em; }
        .btn-delete { background-color: #e74c3c; }
        .btn-edit { background-color: #3498db; }
        
        /* Styles additionnels pour les demandes sans casser le reste */
        .section-demandes { margin-top: 50px; border-top: 2px solid #cfbe4d; padding-top: 20px; }
        .card-demande { background: #111; border: 1px solid #333; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
        .badge-valider { background: #27ae60; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin-left: 5px; }
        .badge-refuser { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; margin-left: 5px; }
    </style>
</head>

<body>
    <header>
        <div class="logo"><img src="logo.webp" alt="Logo" style="height:50px;"></div>
        <div class="titre">
            <h1>Administration</h1>
        </div>
        <div class="header_button">
            <a href="deconnexion.php"><button>SE DÉCONNECTER</button></a>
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
        <div style="margin-bottom: 20px; text-align: center;">
            <a href="admin_joueurs.php"><button style="background-color: #3498db; color: white; padding: 15px 30px; font-size: 1.2em; cursor: pointer;">GÉRER LES CANDIDATS (JOUEURS)</button></a>
            <a href="admin_sondage.php"><button style="background-color: #8e44ad; color: white; padding: 15px 30px; font-size: 1.2em; cursor: pointer; margin-left: 10px;">GÉRER LES SCRUTINS</button></a>
        </div>

        <h2>Gestion des Utilisateurs</h2>
        <p>Il y a actuellement <strong><?= count($utilisateurs) ?></strong> utilisateur(s) inscrit(s).</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['utilisateur_id']) ?></td>
                        <td><?= htmlspecialchars($user['nom']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><strong><?= strtoupper($user['role']) ?></strong></td>
                        <td>
                            <a href="#" class="btn-action btn-edit">Modifier</a>
                            <a href="supprimer_user.php?id=<?= $user['utilisateur_id'] ?>" class="btn-action btn-delete" onclick="return confirm('Supprimer ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="section-demandes">
            <h2>Demandes de changement de rôle</h2>

            <?php if(empty($demandesJournaliste) && empty($demandesAdmin) && empty($demandesMedia)): ?>
                <p>Aucune demande en attente.</p>
            <?php endif; ?>

            <?php foreach ($demandesJournaliste as $d): ?>
                <div class="card-demande">
                    <span><strong>Journaliste :</strong> <?= htmlspecialchars($d['email']) ?> (Code: <?= htmlspecialchars($d['code_journaliste']) ?>)</span>
                    <div>
                        <a href="admin.php?type=journaliste&id=<?= $d['demande_id'] ?>&action_demande=valider" class="badge-valider">Valider</a>
                        <a href="admin.php?type=journaliste&id=<?= $d['demande_id'] ?>&action_demande=refuser" class="badge-refuser">Refuser</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php foreach ($demandesAdmin as $d): ?>
                <div class="card-demande">
                    <span><strong>Admin :</strong> <?= htmlspecialchars($d['email']) ?> (Immat: <?= htmlspecialchars($d['numero_immatriculation']) ?>)</span>
                    <div>
                        <a href="admin.php?type=admin&id=<?= $d['demande_id'] ?>&action_demande=valider" class="badge-valider">Valider</a>
                        <a href="admin.php?type=admin&id=<?= $d['demande_id'] ?>&action_demande=refuser" class="badge-refuser">Refuser</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php foreach ($demandesMedia as $d): ?>
                <div class="card-demande">
                    <span><strong>Média :</strong> <?= htmlspecialchars($d['email']) ?> (Nom: <?= htmlspecialchars($d['nom_media']) ?>)</span>
                    <div>
                        <a href="admin.php?type=media&id=<?= $d['demande_id'] ?>&action_demande=valider" class="badge-valider">Valider</a>
                        <a href="admin.php?type=media&id=<?= $d['demande_id'] ?>&action_demande=refuser" class="badge-refuser">Refuser</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
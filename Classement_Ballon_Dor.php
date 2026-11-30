<?php
    session_start();
    require 'connexion_base_de_donnee.php';

    $stmt = $pdo->query("
        SELECT 
            j.joueur_id,
            j.nom,
            j.prenom,
            COUNT(v.vote_id) as nombre_votes
        FROM joueur j
        LEFT JOIN vote v ON j.joueur_id = v.joueur_joueur_id
        GROUP BY j.joueur_id, j.nom, j.prenom
        ORDER BY nombre_votes DESC
    ");
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Classement</title>
    <style>
        .affichage_classement{
            color: #ffffff;
            margin: 20px auto;
            max-width: 800px;
            border: 2px solid #cfbe4d;
            padding: 20px;
            border-radius: 8px;
        }
        main {
            display: flex;
        flex-direction: column;
        min-height: 80vh;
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
            transition: 
                background-color 0.3s ease,
                color 0.3s ease,
                transform 0.2s ease;
        }

        button:hover {
            background-color: #cfbe4d;
            color: #000;
        }

        button:active {
            transform: scale(0.96);
        }
    </style>
</head>
<body>
    <header> <!-- A SUPPRIMER QUAND IL Y AURA LE HEADER EN UNE SEUL PAGE -->
        <div class="logo">
            <img src="logo.webp" alt="Logo">
        </div>
        <div class="titre">
            <h1>Élection du ballon d'or</h1>
        </div>
    </header>
    <div class="header-separator"></div>   
    <main>
        <div style="text-align:left;"> <a href="site_apres_connecter.php"><button>Retour au menu</button></a></div>
        <br>
        <div class="affichage_classement">
            <?php if (count($result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>NOM DU JOUEUR</th>
                            <th>PRÉNOM DU JOUEUR</th>
                            <th>NOMBRE DE VOTES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                                <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_votes']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-votes">Aucun vote enregistré pour le moment.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
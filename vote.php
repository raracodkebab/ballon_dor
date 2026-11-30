<?php
session_start();
require 'connexion_base_de_donnee.php';

// config DB — à adapter
$host = 'localhost';
$db   = 'ballon_dor';
$user = 'root';
$pass = '';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'journaliste') {
    header("Location: site_apres_connecter.php");
    exit();
}

// récupération des joueurs
$stmt = $pdo->query("SELECT joueur_id, nom, prenom FROM joueur ORDER BY nom, prenom");
$joueurs = $stmt->fetchAll();

// récupération des votant
$stmt = $pdo->query("SELECT a_vote_id, utilisateur_id FROM a_vote");
$votant = $stmt->fetchAll();

//recuperation id user
$id_user = $_SESSION['utilisateur_id'];

// --- FONCTIONS POUR LE VOTE ---

function peut_voter($id_user, $votants) {
    $idsVotants = array_column($votants, 'utilisateur_id');
    return !in_array($id_user, $idsVotants);
}
$peutVoter = peut_voter($id_user, $votant);

function genererClee($longueur = 10) {
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $resultat = '';
    $maxIndex = strlen($caracteres) - 1;

    for ($i = 0; $i < $longueur; $i++) {
        $resultat .= $caracteres[random_int(0, $maxIndex)];
    }

    return $resultat;
}
$cle_vote = genererClee();

// Traitement du formulaire de vote
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['joueur_id'])) {
    $IDjoueurVote = (int)$_POST['joueur_id'];
    
    if ($peutVoter) {
        $resultatVote = vote($peutVoter, $cle_vote, $IDjoueurVote, $id_user, $pdo);
        
        if ($resultatVote) {
            $_SESSION['message_vote'] = "Votre vote a été enregistré avec succès !";
            header("Location: site_apres_connecter.php");
            exit();
        } else {
            $_SESSION['message_erreur'] = "Une erreur est survenue lors de l'enregistrement du vote.";
        }
    } else {
        $_SESSION['message_erreur'] = "Vous avez déjà voté !";
    }
}

//function vote($peutVoter, $cle_vote, $IDjoueurVote, $IDutilisateur){}
function vote($peutVoter, $cle_vote, $IDjoueurVote, $IDutilisateur, $pdo){
    if ($peutVoter) {
        try {
            $pdo->beginTransaction();
            
            // Insertion dans la table 'vote'
            $stmtVote = $pdo->prepare("INSERT INTO vote (cle_vote, joueur_joueur_id) VALUES (:cle_vote, :joueur_id)");
            $stmtVote->execute([
                ':cle_vote' => $cle_vote,
                ':joueur_id' => $IDjoueurVote
            ]);
            
            // Insertion dans la table 'a_vote' (sans référence au vote_id)
            $stmtAVote = $pdo->prepare("INSERT INTO a_vote (utilisateur_id) VALUES (:utilisateur_id)");
            $stmtAVote->execute([
                ':utilisateur_id' => $IDutilisateur
            ]);
            
            $pdo->commit();
            return true;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Erreur lors du vote : " . $e->getMessage());
            return false;
        }
    }
    return false;
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Espace vote</title>
    <style>
        .page-vote{
            color: #ffffff;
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
<body class="page-vote">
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
    <a href="site_apres_connecter.php"><button class="btn-open-menu">Retour au menu</button></a>
    <div>
        <h1>Espace de vote</h1>
    </div>

    <div>
        <form action="" method="post" style="list-style:none;padding:0;margin:0;text-align: center;"> 
        <fieldset class="vote-form">
            <legend>Choisissez un joueur</legend>

            <?php if (empty($joueurs)): ?>
            <p>Aucun joueur trouvé.</p>
            <?php else: ?>
            <ul >
                <?php foreach ($joueurs as $j): 
                    // sécuriser l'affichage
                    $id = (int)$j['joueur_id'];
                    $nom = htmlspecialchars($j['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $prenom = htmlspecialchars($j['prenom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                ?>
                <li style="margin:6px 0;">
                    <label>
                    <input type="radio" name="joueur_id" value="<?= $id ?>" required>
                    <?= $prenom ?> <?= $nom ?>
                    </label>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            
        </fieldset>
        <br>
        <button type="submit" onclick="vote_validation()">Valider</button> 
        </form>
    </div>
    </main>
</body>
</html>


<script>
    function vote_validation() {
        alert("Le vote à bien été pris en compte, vous pouvez retourner au menu");
    }
</script>
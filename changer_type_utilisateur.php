<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: main.php');
    exit;
}

$uid = (int)$_SESSION['utilisateur_id'];

// 1 Récupération des infos utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE utilisateur_id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) { header('Location: main.php'); exit; }

$message = "";

// 2 Traitement du formulaire 
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['choix_role'])) {
    $role = $_POST['role'];

    if ($role === "journaliste" && !empty($_POST['code_journaliste'])) {
        $stmt = $pdo->prepare("SELECT 1 FROM demande_journaliste WHERE utilisateur_id = ?");
        $stmt->execute([$uid]);
        if ($stmt->fetch()) {
        $message = "Vous avez déjà une demande journaliste en cours.";
} else {
        $code = trim($_POST['code_journaliste']);
        $stmt = $pdo->prepare("SELECT * FROM code_journaliste WHERE code = ? AND est_utilise = 0");
        $stmt->execute([$code]);
        if ($stmt->fetch()) {
            // Update code
            $pdo->prepare("UPDATE code_journaliste SET utilisateur_id = ?, est_utilise = 1, date_utilisation = NOW() WHERE code = ?")->execute([$uid, $code]);
            // Insert demande
            $pdo->prepare("INSERT INTO demande_journaliste (utilisateur_id, code_journaliste) VALUES (?, ?)")->execute([$uid, $code]);
            $message = "Demande journaliste enregistrée !";
        } else {
            $message = "Code invalide ou déjà utilisé.";
        }
    }
}
    
    elseif ($role === "admin") {
        $stmt = $pdo->prepare("SELECT 1 FROM demande_admin WHERE utilisateur_id = ?");
        $stmt->execute([$uid]);
        if ($stmt->fetch()) {
        $message = "Vous avez déjà une demande admin en cours.";
} else {
        $estEmploye = ($_POST['employe_admin'] === "oui") ? 1 : 0;
        $sql = "INSERT INTO demande_admin (utilisateur_id, nom, prenom, date_naissance, est_employe, numero_immatricule, contact_nom, contact_prenom, contact_role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([
            $uid, $_POST['nom_admin'], $_POST['prenom_admin'], $_POST['date_naissance_admin'], 
            $estEmploye, $_POST['admin_matricule'] ?? null, $_POST['nom_engage'] ?? null, 
            $_POST['prenom_engage'] ?? null, $_POST['role_engage'] ?? null
        ]);
        $message = "Demande admin envoyée.";
    }
}

    elseif ($role === "media") {
        $stmt = $pdo->prepare("SELECT 1 FROM demande_media WHERE utilisateur_id = ?");
        $stmt->execute([$uid]);
        if ($stmt->fetch()) {
        $message = "Vous avez déjà une demande média en cours.";
} else {
        $aFifa = ($_POST['fifa_numero'] === "oui") ? 1 : 0;
        $numeroFifa = null;
    if ($aFifa === 1 && !empty($_POST['admin_matricule_fifa'])) {
        $numeroFifa = (int) $_POST['admin_matricule_fifa'];
    }
        $sql = "INSERT INTO demande_media (utilisateur_id, nom, prenom, nom_media, type_media, a_numero_journaliste, numero_journaliste, fifa_numero,date_demande) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $pdo->prepare($sql)->execute([
            $uid, $_POST['nom_personne_media'], $_POST['prenom_personne_media'], $_POST['nom_media'], 
            $_POST['type_media'], $aFifa, $_POST['numero_journaliste'], $numeroFifa
        ]);
        $message = "Demande média envoyée.";
    }
}}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Compte</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .card { background:#000; color:#cfbe4d; border:1px solid #cfbe4d; border-radius:8px; padding:16px; margin:20px auto; max-width:700px; }
        .row { display:flex; justify-content:space-between; margin-bottom:8px; }
        .label { color:#d4af37; font-weight:bold; }
        form { max-width:700px; margin: 20px auto; color: white; }
        input, select { display:block; margin: 10px 0; width: 100%; padding: 8px; }
        .success { color: lightgreen; text-align: center; }
    </style>
</head>
<body>
    <h1 style="color: white;">Mon Compte</h1>
     <div style="text-align:left;"> <a href="site_apres_connecter.php"><button>Retour au menu</button></a></div>
     <div class="header-separator"></div>
    <?php if($message): ?> <p class="success"><?= $message ?></p> <?php endif; ?>

    <div class="card">
        <div class="row"><span class="label">Nom:</span><span><?= htmlspecialchars($user['nom']) ?></span></div>
        <div class="row"><span class="label">Prénom:</span><span><?= htmlspecialchars($user['prenom']) ?></span></div>
        <div class="row"><span class="label">E-mail:</span><span><?= htmlspecialchars($user['email']) ?></span></div>
        <div class="row"><span class="label">Rôle:</span><span><?= htmlspecialchars($user['role']) ?></span></div>
        <div class="row"><span class="label">Créé le:</span><span><?= htmlspecialchars($user['date_creation']) ?></span></div>
        <div class="row"><span class="label">Statut:</span><span><?= htmlspecialchars($user['status']) ?></span></div>
    </div>

    <form method="post">
        <label>Choisissez un rôle pour faire une demande :</label>
        <select name="role" onchange="this.form.submit()">
            <option value="">-- Choisir --</option>
            <option value="journaliste" <?= (isset($_POST['role']) && $_POST['role']=='journaliste')?'selected':'' ?>>Journaliste</option>
            <option value="admin" <?= (isset($_POST['role']) && $_POST['role']=='admin')?'selected':'' ?>>Admin</option>
            <option value="media" <?= (isset($_POST['role']) && $_POST['role']=='media')?'selected':'' ?>>Media</option>
        </select>

        <?php if (isset($_POST['role'])): $r = $_POST['role']; ?>
            
            <?php if ($r === "journaliste"): ?>
                <h3>Demande Journaliste</h3>
                <input type="text" name="code_journaliste" placeholder="Code reçu (ex: FGT572cvdt)" required>
            
            <?php elseif ($r === "admin"): ?>
                <h3>Demande Admin</h3>
                <input type="text" name="nom_admin" placeholder="Nom" required>
                <input type="text" name="prenom_admin" placeholder="Prénom" required>
                <input type="date" name="date_naissance_admin" required>
                <select name="employe_admin" id="employe_admin">
                    <option value="">Êtes-vous employé ?</option>
                    <option value="oui">OUI</option>
                    <option value="non">NON</option>
                </select>
                <div id="admin_oui" style="display:none;">
                    <input type="text" name="admin_matricule" placeholder="Numéro immatricule">
                </div>
                <div id="admin_non" style="display:none;">
                    <input type="text" name="nom_engage" placeholder="Nom de l'employeur">
                    <input type="text" name="prenom_engage" placeholder="Prénom employeur">
                    <input type="text" name="role_engage" placeholder="Rôle employeur">
                </div>

            <?php elseif ($r === "media"): ?>
                <h3>Demande Média</h3>
                <input type="text" name="nom_personne_media" placeholder="Votre Nom" required>
                <input type="text" name="prenom_personne_media" placeholder="Votre Prénom" required>
                <input type="text" name="nom_media" placeholder="Nom du média (ex: L'Équipe)" required>
                <select name="type_media">
                    <option value="tv">Télévision</option>
                    <option value="presse">Presse</option>
                    <option value="radio">Radio</option>
                    <option value="internet">Internet</option>
                </select>
                <input type="text" name="numero_journaliste" placeholder="N° Journaliste" required>
                <select name="fifa_numero" id="fifa_numero">
                    <option value="non">Avez-vous un numéro FIFA ?</option>
                    <option value="oui">OUI</option>
                    <option value="non">NON</option>
                </select>
                <div id="fifa_oui" style="display:none;">
                    <input type="text" name="admin_matricule_fifa" placeholder="Numéro FIFA">
                </div>
            <?php endif; ?>

            <?php if ($r !== ""): ?>
                <button type="submit" name="choix_role" style="background:#cfbe4d; font-weight:bold; cursor:pointer;">VALIDER LA DEMANDE</button>
            <?php endif; ?>

        <?php endif; ?>
    </form>

    <script>
    document.addEventListener("change", (e) => {
        if (e.target.id === "employe_admin") {
            document.getElementById("admin_oui").style.display = e.target.value === "oui" ? "block" : "none";
            document.getElementById("admin_non").style.display = e.target.value === "non" ? "block" : "none";
        }
        if (e.target.id === "fifa_numero") {
            document.getElementById("fifa_oui").style.display = e.target.value === "oui" ? "block" : "none";
        }
    });
    </script>
</body>
</html>
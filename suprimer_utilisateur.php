<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: site_apres_connecter.php");
    exit();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    if ($id == $_SESSION['user_id']) {
        header("Location: admin.php");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE utilisateur_id = ?");
    $stmt->execute([$id]);
}

header("Location: admin.php");
exit();
?>
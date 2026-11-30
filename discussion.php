<?php
session_start();
require 'connexion_base_de_donnee.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: main.php");
    exit;
}

$me = $_SESSION['utilisateur_id'];

// --- 1. FONCTIONS (Doit être en haut) ---
function peutContacter($roleExp, $roleDest) {
    // 1. Personne ne peut contacter un ADMIN via ce système
    if ($roleDest === 'admin') return false;

    // 2. USER : peut contacter d'autres USER et les MEDIA
    if ($roleExp === 'user') {
        return ($roleDest === 'user' || $roleDest === 'media');
    }

    // 3. MEDIA : peut contacter tout le monde (User et Media) SAUF les Journalistes
    if ($roleExp === 'media') {
        return ($roleDest !== 'journaliste');
    }

    // 4. JOURNALISTE : 
    if ($roleExp === 'journaliste') {
        // Peuvent se contacter entre eux sauf durant la période de vote (7 juin au 7 août)
        if ($roleDest === 'journaliste') {
            $aujourdhui = date('m-d');
            if ($aujourdhui >= "06-07" && $aujourdhui <= "08-07") return false;
            return true;
        }
        return false; // Ne peuvent contacter ni User ni Media selon tes règles précédentes
    }
    
    return false;
}

// --- 2. ACTIONS AJAX ---
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'charger' && isset($_GET['id'])) {
        $other = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE (expediteur_id = :me AND destinataire_id = :other) OR (expediteur_id = :other AND destinataire_id = :me) ORDER BY date_envoi ASC");
        $stmt->execute(['me' => $me, 'other' => $other]);
        foreach ($stmt->fetchAll() as $msg) {
            $classe = ($msg['expediteur_id'] == $me) ? 'sent' : 'received';
            echo "<div class='message $classe'>" . htmlspecialchars($msg['contenu']) . "</div>";
        }
        exit;
    }

    if ($_GET['action'] === 'envoyer') {
        $dest_id = (int)$_POST['dest_id'];
        $texte = trim($_POST['message']);
        if (!empty($texte)) {
            $stmt = $pdo->prepare("INSERT INTO messages (expediteur_id, destinataire_id, contenu, date_envoi) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$me, $dest_id, $texte]);
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Discussion</title>
    <style>
        body { background-color: #000; color: #cfbe4d; font-family: "Raleway", sans-serif; margin: 0; padding-top: 50px; }
        .chat-container { display: flex; max-width: 1200px; margin: 20px auto; height: 80vh; border: 1px solid #cfbe4d; position: relative; overflow: hidden; }
        
        /* Barre gauche (Discussions récentes) */
        .contacts-bar { width: 30%; border-right: 1px solid #cfbe4d; background: #111; overflow-y: auto; }
        
        /* Fenêtre de chat */
        .chat-window { width: 70%; display: flex; flex-direction: column; background: #050505; }
        .messages-display { flex-grow: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; }
        .message { max-width: 70%; margin-bottom: 10px; padding: 12px; border-radius: 10px; word-wrap: break-word; }
        .sent { align-self: flex-end; background: #cfbe4d; color: #000; }
        .received { align-self: flex-start; background: #222; color: #fff; border: 1px solid #444; }

        /* Menu latéral droit (Caché par défaut) */
        #right-menu {
            position: absolute; right: -300px; top: 0; width: 300px; height: 100%;
            background: #111; border-left: 1px solid #cfbe4d; transition: 0.3s; z-index: 10;
        }
        #right-menu.open { right: 0; }
        .menu-overlay { display:none; position: fixed; top:0; left:0; width:100%; height:100%; z-index:5; }

        .contact-item { padding: 15px; border-bottom: 1px solid #222; cursor: pointer; text-align: left; }
        .contact-item:hover { background: #1a1a1a; }
        .search-bar { width: 90%; padding: 10px; margin: 10px; background: #222; border: 1px solid #cfbe4d; color: #fff; }
        .btn-open-menu { background: #cfbe4d; color: #000; border: none; padding: 10px 20px; cursor: pointer; font-weight: bold; margin-bottom: 10px; }
        .input-area { padding: 15px; border-top: 1px solid #cfbe4d; display: flex; }
        .input-area input { flex-grow: 1; padding: 10px; background: #111; border: 1px solid #444; color: #fff; }
        .input-area button { background: #cfbe4d; border: none; padding: 0 20px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Discussion</h1>
    <div style="display:flex; justify-content: space-around; align-items: center; max-width: 1200px; margin: auto;">
        <a href="site_apres_connecter.php"><button class="btn-open-menu">Retour au menu</button></a>
        <button class="btn-open-menu" onclick="toggleMenu()">👤 Voir tous les contacts</button>
    </div>

    <div class="chat-container">
        <div class="contacts-bar">
            <input type="text" id="contactSearch" class="search-bar" placeholder="Filtrer..." onkeyup="filtrerContacts()">
            <div id="liste-contacts">
                <?php
                // Récupérer le rôle de l'utilisateur connecté
                $stmtMe = $pdo->prepare("SELECT role FROM utilisateur WHERE utilisateur_id = ?");
                $stmtMe->execute([$me]);
                $myRole = $stmtMe->fetch()['role'];
                
                $stmt = $pdo->prepare("SELECT utilisateur_id, nom, prenom, role FROM utilisateur WHERE utilisateur_id != ?");
                $stmt->execute([$me]);
                foreach ($stmt->fetchAll() as $contact) {
                    if (peutContacter($myRole, $contact['role'])) {
                        $nom = htmlspecialchars($contact['nom'] . " " . $contact['prenom']);
                        echo "<div class='contact-item contact-box' onclick='ouvrirDiscussion({$contact['utilisateur_id']}, \"$nom\")'>";
                        echo "<strong class='nom-contact'>$nom</strong><br><small>".strtoupper($contact['role'])."</small></div>";
                    }
                }
                ?>
            </div>
        </div>

        <div class="chat-window">
            <div id="chat-header" style="padding: 15px; background: #111; border-bottom: 1px solid #cfbe4d; font-weight: bold;">
                Sélectionnez un contact
            </div>
            <div class="messages-display" id="messages-box"></div>
            <form class="input-area" id="chat-form">
                <input type="hidden" id="destinataire_id" value="">
                <input type="text" id="message-text" placeholder="Écrivez votre message..." required autocomplete="off">
                <button type="submit">Envoyer</button>
            </form>
        </div>

        <div id="right-menu">
            <div style="padding: 15px; border-bottom: 1px solid #cfbe4d; background: #cfbe4d; color: #000; font-weight: bold; display: flex; justify-content: space-between;">
                <span>Utilisateurs</span>
                <span style="cursor:pointer" onclick="toggleMenu()">✖</span>
            </div>
            <div style="overflow-y: auto; height: 90%;">
                <?php // Même boucle pour le menu de droite
                $stmt->execute([$me]); 
                foreach ($stmt->fetchAll() as $contact) {
                    if (peutContacter($myRole, $contact['role'])) {
                        $nom = htmlspecialchars($contact['nom'] . " " . $contact['prenom']);
                        echo "<div class='contact-item' onclick='ouvrirDiscussion({$contact['utilisateur_id']}, \"$nom\"); toggleMenu();'>$nom</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        function toggleMenu() { document.getElementById('right-menu').classList.toggle('open'); }

        function ouvrirDiscussion(id, nom) {
            document.getElementById('destinataire_id').value = id;
            document.getElementById('chat-header').innerText = "Discussion avec " + nom;
            chargerMessages(id);
        }

        function chargerMessages(id) {
            fetch(`discussion.php?action=charger&id=${id}`)
                .then(r => r.text())
                .then(html => {
                    const box = document.getElementById('messages-box');
                    box.innerHTML = html;
                    box.scrollTop = box.scrollHeight;
                });
        }

        document.getElementById('chat-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('destinataire_id').value;
            const msg = document.getElementById('message-text').value;
            if(!id) return alert("Sélectionnez un contact");

            fetch('discussion.php?action=envoyer', {
                method: 'POST',
                body: new URLSearchParams({ 'dest_id': id, 'message': msg })
            }).then(() => {
                document.getElementById('message-text').value = '';
                chargerMessages(id);
            });
        });

        function filtrerContacts() {
            let val = document.getElementById('contactSearch').value.toLowerCase();
            let items = document.getElementsByClassName('contact-box');
            for (let i of items) {
                let nom = i.querySelector('.nom-contact').innerText.toLowerCase();
                i.style.display = nom.includes(val) ? "block" : "none";
            }
        }

        setInterval(() => {
            const id = document.getElementById('destinataire_id').value;
            if(id) chargerMessages(id);
        }, 3000);
    </script>
</body>
</html>
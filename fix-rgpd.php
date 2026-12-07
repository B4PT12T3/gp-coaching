<?php
// Sécurité basique — supprime ce fichier après utilisation
define('SECRET', 'gpfix2026');
if (!isset($_GET['key']) || $_GET['key'] !== SECRET) {
    die('Accès refusé');
}

require_once __DIR__ . '/admin/includes/db.php';

$pdo = getDB();

// 1. Corriger l'email
$stmt = $pdo->prepare("UPDATE " . DB_PREFIX . "content SET valeur = REPLACE(valeur, 'gp2coach@mail.com', 'gilles@gpcoaching.fr') WHERE page = 'rgpd' AND cle = 'contenu'");
$stmt->execute();
echo "Email corrigé : " . $stmt->rowCount() . " ligne(s) modifiée(s)<br>";

// 2. Afficher le contenu actuel pour vérifier
$stmt2 = $pdo->prepare("SELECT valeur FROM " . DB_PREFIX . "content WHERE page = 'rgpd' AND cle = 'contenu'");
$stmt2->execute();
$row = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "<hr><pre>" . htmlspecialchars($row['valeur']) . "</pre>";
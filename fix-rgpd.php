<?php
define('SECRET', 'gpfix2026');
if (!isset($_GET['key']) || $_GET['key'] !== SECRET) {
    die('Accès refusé');
}

define('DB_HOST',    '91.216.107.219');
define('DB_NAME',    'gpcoa2829021');
define('DB_USER',    'gpcoa2829021');
define('DB_PASS',    'bZ4-meuFqUhSxSY');
define('DB_CHARSET', 'utf8mb4');

// Forcer le préfixe prod quel que soit le domaine
define('DB_PREFIX', 'gp_');

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// 1. Corriger l'email
$stmt = $pdo->prepare("UPDATE gp_content SET valeur = REPLACE(valeur, 'gp2coach@mail.com', 'gilles@gpcoaching.fr') WHERE page = 'rgpd' AND cle = 'contenu'");
$stmt->execute();
echo "<b>Email corrigé :</b> " . $stmt->rowCount() . " ligne(s) modifiée(s)<br><br>";

// 2. Afficher le contenu actuel
$row = $pdo->query("SELECT valeur FROM gp_content WHERE page = 'rgpd' AND cle = 'contenu'")->fetch(PDO::FETCH_ASSOC);
echo "<b>Contenu actuel :</b><hr><pre>" . htmlspecialchars($row['valeur'] ?? '(vide)') . "</pre>";
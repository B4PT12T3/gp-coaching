<?php
define('SECRET', 'gpfix2026');
if (!isset($_GET['key']) || $_GET['key'] !== SECRET) die('Accès refusé');

define('DB_HOST',    '91.216.107.219');
define('DB_NAME',    'gpcoa2829021');
define('DB_USER',    'gpcoa2829021');
define('DB_PASS',    'bZ4-meuFqUhSxSY');
define('DB_CHARSET', 'utf8mb4');
define('DB_PREFIX',  'gp_');

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$row = $pdo->query("SELECT valeur FROM gp_content WHERE page = 'rgpd' AND cle = 'contenu'")->fetch(PDO::FETCH_ASSOC);
$contenu = $row['valeur'];

// 1. Corriger section 4 : supprimer la phrase niant GA
$contenu = preg_replace(
    '/\s*GP Coaching n\'utilise pas Google Analytics ni d\'autre outil de mesure d\'audience ou de suivi statistique sur le site\./',
    '',
    $contenu
);

// 2. Corriger section 10 : remplacer la liste niant GA
$contenu = preg_replace(
    '/<p>Le site n\'utilise pas\s*:<\/p>\s*<ul>.*?<\/ul>/s',
    '<p>Le site utilise Google Analytics pour mesurer son audience de manière anonyme, uniquement après votre consentement explicite. Il n\'utilise pas de pixel Facebook, de pixel LinkedIn, ni de dispositif publicitaire ou de retargeting.</p>',
    $contenu
);

$stmt = $pdo->prepare("UPDATE gp_content SET valeur = ? WHERE page = 'rgpd' AND cle = 'contenu'");
$stmt->execute([$contenu]);
echo "<b>Corrections appliquées :</b> " . $stmt->rowCount() . " ligne(s) modifiée(s)<br><br>";
echo "<b>Contenu mis à jour :</b><hr><pre>" . htmlspecialchars($contenu) . "</pre>";
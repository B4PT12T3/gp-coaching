<?php
define('SECRET', 'gpfix2026');
if (!isset($_GET['key']) || $_GET['key'] !== SECRET) die('Accès refusé');

define('DB_HOST',    '91.216.107.219');
define('DB_NAME',    'gpcoa2829021');
define('DB_USER',    'gpcoa2829021');
define('DB_PASS',    'bZ4-meuFqUhSxSY');
define('DB_CHARSET', 'utf8mb4');

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

foreach (['gp_content', 'test_content'] as $table) {
    echo "<h3>Table : $table</h3>";

    $row = $pdo->query("SELECT valeur FROM $table WHERE page = 'rgpd' AND cle = 'contenu'")->fetch(PDO::FETCH_ASSOC);
    if (!$row) { echo "<p>Aucune ligne trouvée.</p>"; continue; }

    $contenu = $row['valeur'];

    // 1. Corriger email
    $contenu = str_replace('gp2coach@mail.com', 'gilles@gpcoaching.fr', $contenu);

    // 2. Supprimer phrase niant GA en section 4
    $contenu = preg_replace(
        '/\s*GP Coaching n\'utilise pas Google Analytics ni d\'autre outil de mesure d\'audience ou de suivi statistique sur le site\./',
        '',
        $contenu
    );

    // 3. Remplacer liste niant GA en section 10
    $contenu = preg_replace(
        '/<p>Le site n\'utilise pas\s*:<\/p>\s*<ul>.*?<\/ul>/s',
        '<p>Le site utilise Google Analytics pour mesurer son audience de manière anonyme, uniquement après votre consentement explicite. Il n\'utilise pas de pixel Facebook, de pixel LinkedIn, ni de dispositif publicitaire ou de retargeting.</p>',
        $contenu
    );

    $stmt = $pdo->prepare("UPDATE $table SET valeur = ? WHERE page = 'rgpd' AND cle = 'contenu'");
    $stmt->execute([$contenu]);
    echo "<p>✅ " . $stmt->rowCount() . " ligne(s) modifiée(s)</p>";
}

echo "<p><strong>Terminé.</strong></p>";
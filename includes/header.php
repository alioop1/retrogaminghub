<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
  <meta name="description" content="<?= isset($pageDesc) ? htmlspecialchars($pageDesc) : 'Play retro games online for free — NES, SNES, N64, PS1, Arcade & more.' ?>"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Orbitron:wght@700;900&family=Audiowide&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/main.css?v=<?= VERSION ?>"/>
  <?php if(isset($extraCss)): foreach($extraCss as $css): ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/<?= $css ?>?v=<?= VERSION ?>"/>
  <?php endforeach; endif; ?>
</head>
<body class="<?= isset($bodyClass) ? $bodyClass : '' ?>">

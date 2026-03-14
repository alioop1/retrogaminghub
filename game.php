<?php
// game.php
require_once 'includes/config.php';
$consoles = require 'data/consoles.php';
$allGames = require 'data/games.php'; 

$consoleSlug = preg_replace('/[^a-z0-9_-]/', '', $_GET['console'] ?? '');
$gameSlug    = preg_replace('/[^a-z0-9_-]/', '', $_GET['slug']    ?? '');

if (!isset($consoles[$consoleSlug])) { http_response_code(404); die('Console not found'); }

$console  = $consoles[$consoleSlug];
$games    = $allGames[$consoleSlug] ?? [];
$game     = null;

foreach ($games as $g) {
  if ($g['slug'] === $gameSlug) { $game = $g; break; }
}

if (!$game) { http_response_code(404); die('Game not found'); }

$pageTitle = $game['name'];
$bodyClass = 'page-game-body';
$extraCss  = ['game.css'];
require 'includes/header.php';

// =======================================================
// הפתרון הסופי למניעת קריסות WebAssembly 
// =======================================================
$romUrl = $game['rom'];
$currentHost = $_SERVER['HTTP_HOST'];

// 1. מחלצים את הלינק המקורי והנקי מתוך הפרוקסי הישן (אם קיים)
$originalUrl = $romUrl;
if (strpos($romUrl, 'proxy.php?url=') !== false) {
    $parts = explode('url=', $romUrl);
    if (isset($parts[1])) {
        $originalUrl = urldecode($parts[1]);
    }
}

// 2. קביעת ליבה (Core) וביוס עם נתיב אבסולוטי
$core = $console['core'];
$biosUrl = null;

if ($consoleSlug === 'arcade' || strpos(strtolower($core), 'mame') !== false) {
    
    // זיהוי הליבה הדרושה לפי הלינק של archive.org (אם יש בו "plus" נשתמש בפלוס)
    if (strpos(strtolower($originalUrl), 'plus') !== false || strpos(strtolower($core), 'plus') !== false) {
        $core = 'mame2003_plus';
    } else {
        $core = 'mame2003';
    }
    
    // התאמת הביוס לפי התיקייה שצילמת (/assets/bios/)
    // שימוש בכתובת מלאה (https) קריטי למניעת הקריסה שחווית!
    $romFileName = strtolower(basename(parse_url($originalUrl, PHP_URL_PATH)));
    $searchStr   = $romFileName . ' ' . strtolower($game['name'] ?? '');
    
    if (preg_match('/(kov|dfront|orleg|martmast|pgm|the gladiator|demon front)/i', $searchStr)) {
        $biosUrl = 'https://' . $currentHost . '/assets/bios/pgm.zip';
    } elseif (preg_match('/(killbld|isgsm|gladiator)/i', $searchStr)) {
        $biosUrl = 'https://' . $currentHost . '/assets/bios/isgsm.zip';
    } else {
        $biosUrl = 'https://' . $currentHost . '/assets/bios/neogeo.zip';
    }

    // מעקף הפרוקסי שלא מצריך htaccess (משתמש בטריק של נתיב וירטואלי)
    if (preg_match('/^https?:\\/\\//i', $originalUrl) && strpos($originalUrl, $currentHost) === false) {
        $filename = basename(parse_url($originalUrl, PHP_URL_PATH));
        if (empty($filename) || substr($filename, -4) !== '.zip') $filename = 'rom.zip';
        $romUrl = 'https://' . $currentHost . '/proxy.php/' . rawurlencode($filename) . '?url=' . urlencode($originalUrl);
    } else {
        $romUrl = $originalUrl;
    }

} else {
    // שאר הקונסולות - פרוקסי רגיל
    if (preg_match('/^https?:\\/\\//i', $originalUrl) && strpos($originalUrl, $currentHost) === false) {
        $filename = basename(parse_url($originalUrl, PHP_URL_PATH));
        if (empty($filename)) $filename = 'rom.zip';
        $romUrl = 'https://' . $currentHost . '/proxy.php/' . rawurlencode($filename) . '?url=' . urlencode($originalUrl);
    } else {
        $romUrl = $originalUrl;
    }
}
// =======================================================
?>

<div class="page-game">

  <header class="game-topbar">
    <a href="/console/<?= $consoleSlug ?>" class="back-btn">← <?= htmlspecialchars($console['name']) ?></a>
    <h1 class="game-topbar-title"><?= htmlspecialchars($game['name']) ?></h1>
    <div class="game-controls-hint">
      <span>⌨ Arrow keys / WASD</span>
      <span>Z = A  |  X = B</span>
      <button id="fullscreenBtn" class="btn-fs">⛶ Fullscreen</button>
    </div>
  </header>

  <div class="emulator-wrap" id="emulatorWrap">
    <div id="game"></div>
  </div>
  
</div>

<script>
  window.EJS_player              = '#game';
  window.EJS_core                = '<?= $core ?>';
  window.EJS_gameName            = <?= json_encode($game['name']) ?>;
  window.EJS_gameUrl             = '<?= $romUrl ?>'; 
  
  <?php if (!empty($biosUrl)): ?>
  // טעינת הביוס מהכתובת האבסולוטית כדי למנוע קריסה
  window.EJS_biosUrl             = '<?= $biosUrl ?>';
  <?php endif; ?>
  
  window.EJS_pathtodata          = '<?= EMULATOR_CDN ?>';
  window.EJS_startOnLoaded       = true;
  window.EJS_fullscreenOnLoading = false;
  
  window.EJS_Buttons = {
    playPause: true, restart: true, mute: true, settings: true,
    fullscreen: true, saveState: true, loadState: true,
    screenRecord: false
  };
</script>
<script src="<?= EMULATOR_CDN ?>loader.js"></script>

<script>
  document.getElementById('fullscreenBtn').addEventListener('click', () => {
    const wrap = document.getElementById('emulatorWrap');
    if (!document.fullscreenElement) {
      wrap.requestFullscreen().catch(err => {
        console.error(`Error attempting to enable fullscreen: ${err.message}`);
      });
    } else {
      document.exitFullscreen();
    }
  });
</script>

<?php require 'includes/footer.php'; ?>
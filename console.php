<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
$consoles = require 'data/consoles.php';

$slug = preg_replace('/[^a-z0-9_-]/', '', $_GET['slug'] ?? '');
if (!isset($consoles[$slug])) { http_response_code(404); die('Console not found.'); }

$console = $consoles[$slug];
$pdo     = getPDO();
$games   = [];
$total   = 0;

$dbPlatformMap = [
    'arcade'      => 'mame2003plus',
    'playstation' => 'psx',
    'nes'         => 'nes',
    'snes'         => 'snes',
    'n64'         => 'n64',
    'gba'         => 'gba',
    'psp'         => 'psp',
    'genesis'     => 'genesis',
    'saturn'      => 'saturn',
    'turbografx'  => 'turbografx'
];
$dbPlatform = $dbPlatformMap[$slug] ?? $slug;

$sortAllowed = ['play_count'=>'play_count DESC','title'=>'title ASC','year'=>'upload_date DESC'];
$sort   = $sortAllowed[$_GET['sort'] ?? ''] ?? 'title ASC';
$search = trim($_GET['q'] ?? '');

try {
    if ($search !== '') {
        $stmt = $pdo->prepare("SELECT * FROM games WHERE platform=? AND title LIKE ? ORDER BY $sort");
        $stmt->execute([$dbPlatform, "%$search%"]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM games WHERE platform=? ORDER BY $sort");
        $stmt->execute([$dbPlatform]);
    }
    $games = $stmt->fetchAll();
    $total = count($games);
} catch (Exception $e) {
    die("<div style='background:red;color:white;padding:20px;'>Database Error: " . $e->getMessage() . "</div>");
}

$pageTitle = $console['name'] . ' Games';
$extraCss  = ['console.css'];
$extraJs   = ['search.js'];
require 'includes/header.php';
?>

<div class="page-console-wrapper">
  <div class="c-left">
    <div class="c-header">
      <a href="/" class="c-back-btn">← Home</a>
      <div class="c-title-box">
        <p class="c-tagline">PLAY RETRO GAMES ONLINE</p>
        <h1 class="c-brand-name" style="--sys-color:<?= $console['color'] ?>">
          <?= htmlspecialchars($console['name']) ?>
        </h1>
      </div>
    </div>
    <div class="c-retro-setup" style="--sys-color:<?= $console['color'] ?>">
      <div class="tv-wrapper">
        <div class="tv-frame">
          <div class="tv-inner-bezel">
            <div class="tv-screen">
              <div class="tv-idle-state">
                <span><?= htmlspecialchars($console['name']) ?></span>
                <small>READY</small>
              </div>
              <video id="previewPlayer" autoplay loop muted playsinline></video>
              <div class="tv-scanlines"></div>
              <div class="tv-glare"></div>
            </div>
          </div>
          <div class="tv-logo">RETRO.IL</div>
          <div class="tv-led"></div>
        </div>
      </div>
      <?php $img = $console['console_img'] ?? 'images/cabinet.png'; ?>
      <img src="/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($console['name']) ?>" class="c-hardware-img" onerror="this.style.opacity='0'"/>
      <div class="c-img-fade"></div>
    </div>
  </div>

  <div class="c-right">
    <div class="c-right-bg" style="--sys-color:<?= $console['color'] ?>"></div>
    <div class="c-toolbar">
      <input type="text" class="c-search-input" id="search" placeholder="Search <?= htmlspecialchars($console['name']) ?> games..." value="<?= htmlspecialchars($search) ?>" autocomplete="off" style="--sys-color:<?= $console['color'] ?>"/>
      <div class="c-toolbar-actions">
        <span class="c-game-count"><?= $total ?></span>
        <select class="c-sort-sel" id="sortSelect" onchange="applySort(this.value)" style="--sys-color:<?= $console['color'] ?>">
          <option value="title" <?= ($sort==='title ASC')?'selected':'' ?>>A–Z</option>
          <option value="play_count" <?= ($sort==='play_count DESC')?'selected':'' ?>>Most Played</option>
          <option value="year" <?= ($sort==='upload_date DESC')?'selected':'' ?>>Newest</option>
        </select>
      </div>
    </div>

    <div class="c-game-list" id="gamesGrid">
      <?php if (empty($games)): ?>
        <p class="c-no-games">No games found.</p>
      <?php else: foreach ($games as $game):
        $title = htmlspecialchars($game['title'] ?? '');
        
        // ===== התיקון הקריטי: החלפת הכתובות השבורות אוטומטית =====
        $hasCover = !empty($game['cover_image']) && strpos($game['cover_image'], 'default_cover') === false;
        if ($hasCover) {
            $cover = $game['cover_image'];
            // מחליף את revyou.sbs ב-cadik.top
            $cover = str_replace('https://revyou.sbs/assets/images/covers/', 'https://cadik.top/assets/images/covers/', $cover);
            
            // ואם זה שמור במסד בכלל בלי HTTP בהתחלה (כנתיב יחסי):
            if (strpos($cover, 'assets/images/covers/') === 0 || strpos($cover, '/assets/images/covers/') === 0) {
                $cover = 'https://cadik.top/' . ltrim($cover, '/');
            }
        } else {
            $cover = BASE_URL . '/assets/images/default_cover.png';
        }
        // =======================================================
        
        $video = $game['video_url'] ?? '';
        $cleanTitle = preg_replace('/[^A-Za-z0-9]+/i', '-', strtolower(trim($game['title'])));
        $gameSlug = trim($cleanTitle, '-') . '-' . $game['id'];
        $href  = '/game/'.$slug.'/'.$gameSlug;
      ?>
      <a href="<?= $href ?>" class="c-game-item" style="--sys-color:<?= $console['color'] ?>" data-name="<?= strtolower($title) ?>" data-video="<?= htmlspecialchars($video) ?>">
        
        <img src="<?= htmlspecialchars($cover) ?>" alt="<?= $title ?>" loading="lazy" class="c-game-logo" onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/default_cover.png';"/>
        
        <div class="c-game-info">
            <span class="c-game-text"><?= $title ?></span>
            <span class="c-game-sub">SELECT GAME</span>
        </div>

        <?php if (!empty($game['play_count'])): ?>
          <span class="c-plays">▶ <?= number_format($game['play_count']) ?></span>
        <?php endif; ?>
        
      </a>
      <?php endforeach; endif; ?>
    </div>
    <p class="c-no-results" id="noResults" style="display:none;">No games match your search.</p>
  </div>
</div>

<script>
function applySort(val) {
  const url = new URL(window.location.href);
  url.searchParams.set('sort', val);
  window.location.href = url.toString();
}
</script>
<?php require 'includes/footer.php'; ?>
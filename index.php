<?php
require_once 'includes/config.php';
$consoles   = require 'data/consoles.php';
$pageTitle  = 'Play Retro Games Online';
$pageDesc   = 'Play retro arcade games online — NES, SNES, N64, PS1, Arcade & more.';
require 'includes/header.php';
?>

<style>
/* =========================================
   טלוויזיית רטרו ב-100% קוד CSS (ללא תמונות!)
   ========================================= */
.tv-zone {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px 0 40px 0;
}

.pure-css-tv {
    position: relative;
    width: 500px;
    height: 380px;
    background: #2a2a2a; /* פלסטיק אפור כהה של ניינטיז */
    border-radius: 40px;
    box-shadow: 
        inset -5px -5px 20px rgba(0,0,0,0.8),
        inset 5px 5px 20px rgba(255,255,255,0.1),
        15px 15px 40px rgba(0,0,0,0.6);
    padding: 25px;
    display: flex;
    justify-content: space-between;
}

/* המסגרת הפנימית של המסך */
.tv-bezel {
    width: 78%;
    height: 100%;
    background: #0a0a0a;
    border-radius: 25px;
    padding: 15px;
    box-shadow: inset 0 0 25px #000;
}

/* המסך עצמו - יושב תמיד בול במקום! */
.tv-screen-container {
    width: 100%;
    height: 100%;
    position: relative;
    background: #050505;
    /* קימור עדין כדי שזה ייראה כמו טלוויזיית CRT שמנה */
    border-radius: 50% / 5%; 
    overflow: hidden;
    box-shadow: inset 0 0 20px rgba(0,0,0,1);
    border: 2px solid #1a1a1a;
}
.tv-screen-container::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    border-radius: 5% / 50%;
    box-shadow: inset 0 0 15px rgba(0,0,0,0.9);
    z-index: 5;
    pointer-events: none;
}

/* הפאנל של הכפתורים בצד ימין */
.tv-panel {
    width: 18%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
}

/* גריל של רמקול */
.tv-speaker {
    width: 80%;
    height: 35%;
    background: repeating-linear-gradient(0deg, #111, #111 3px, #222 3px, #222 6px);
    border-radius: 5px;
    box-shadow: inset 0 2px 5px rgba(0,0,0,0.8);
}

/* כפתורי ווליום וערוצים אנלוגיים */
.tv-knobs {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.knob {
    width: 45px;
    height: 45px;
    background: radial-gradient(circle at 30% 30%, #555, #111);
    border-radius: 50%;
    box-shadow: 5px 5px 10px rgba(0,0,0,0.6), inset -2px -2px 5px rgba(0,0,0,0.5), inset 2px 2px 5px rgba(255,255,255,0.2);
    border: 2px solid #1a1a1a;
    position: relative;
}
.knob::after {
    content: ''; position: absolute; top: 5px; left: 50%; width: 4px; height: 12px; background: #000; border-radius: 2px; transform: translateX(-50%);
}

/* כפתור הפעלה ונורת לד אדומה דולקת */
.tv-power {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}
.power-led {
    width: 10px; height: 10px; background: #ff2a2a; border-radius: 50%; box-shadow: 0 0 12px #ff2a2a, inset 0 0 4px #fff;
}
.power-btn {
    width: 35px; height: 15px; background: #111; border-radius: 4px; box-shadow: inset 0 2px 5px rgba(0,0,0,0.8), 0 2px 0 rgba(255,255,255,0.1);
}

/* תמונת המשחק שמתחלפת */
#dynamicScreen {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.85;
    transition: opacity 0.2s ease, transform 0.2s ease;
}

/* קווי סריקה של רטרו (Scanlines) וברק זכוכית */
.crt-overlay {
    position: absolute; top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.3) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
    background-size: 100% 4px, 6px 100%;
    z-index: 10; pointer-events: none;
}
.glass-glare {
    position: absolute; top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 40%);
    z-index: 11; pointer-events: none;
}
</style>

<div class="site">

  <div class="panel-left">
    <div class="brand-header">
      <p class="tagline"><?= SITE_TAGLINE ?></p>
      <h1 class="brand-name">
        RETRO<span>.IL</span><span class="brand-cursor">_</span>
      </h1>
    </div>
    
    <div class="tv-zone">
      <div class="pure-css-tv">
        
        <div class="tv-bezel">
          <div class="tv-screen-container">
            <img src="/assets/images/default_screen.png" id="dynamicScreen" alt="TV Screen">
            <div class="crt-overlay"></div>
            <div class="glass-glare"></div>
          </div>
        </div>
        
        <div class="tv-panel">
          <div class="tv-speaker"></div>
          <div class="tv-knobs">
            <div class="knob"></div>
            <div class="knob"></div>
          </div>
          <div class="tv-power">
            <div class="power-led"></div>
            <div class="power-btn"></div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="panel-right">
    <nav class="console-nav" id="consoleNav">
      <?php foreach ($consoles as $slug => $con): ?>
      <a href="console/<?= $slug ?>"
         class="con <?= !empty($con['featured']) ? 'con-featured' : '' ?>"
         data-id="<?= $slug ?>"
         data-color="<?= $con['color'] ?>">

        <?php if ($slug === 'turbografx'): ?>
          <span class="tg-logo"><span class="tg-o"></span> TURBOGRAFX 16</span>

        <?php elseif ($slug === 'saturn'): ?>
          <span class="sat-logo"><span class="sat-ring">◎</span> SEGA <b>SATURN</b></span>

        <?php elseif ($slug === '3do'): ?>
          <span class="tdo-logo"><span class="dot-r">●</span><span class="dot-y">●</span><span class="dot-g">●</span> 3DO</span>

        <?php elseif ($slug === 'playstation'): ?>
          <span class="ps-logo"><span class="ps-sym">Ψ</span> PlayStation</span>

        <?php elseif ($slug === 'arcade'): ?>
          <span class="arc-logo">🕹 ARCADE</span>

        <?php elseif ($slug === 'genesis'): ?>
          <span class="gen-logo">SEGA GENESIS</span>

        <?php elseif ($slug === 'nes'): ?>
          <span class="nes-logo">Nintendo</span>
          <small class="con-sub">Entertainment System</small>

        <?php elseif ($slug === 'snes'): ?>
          <span class="snes-logo">Super Nintendo</span>
          <small class="con-sub">Entertainment System</small>

        <?php elseif ($slug === 'n64'): ?>
          <span class="n64-logo">
            <span class="n64-n">N</span>
            <span class="n64-text">NINTENDO 64</span>
          </span>

        <?php elseif ($slug === 'gba'): ?>
          <span class="gba-logo">GAMEBOY ADVANCE</span>
          
        <?php else: ?>
          <span class="arc-logo"><?= htmlspecialchars($con['name']) ?></span>
        <?php endif; ?>
        
      </a>
      <?php endforeach; ?>
    </nav>
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const screenImg = document.getElementById('dynamicScreen');
    const consoles = document.querySelectorAll('.con');
    const defaultImage = '/assets/images/default_screen.png';

    consoles.forEach(con => {
        con.addEventListener('mouseenter', function() {
            const slug = this.getAttribute('data-id');
            // מושך תמונות של קונסולות מהתיקייה
            const newSrc = '/assets/images/consoles/' + slug + '.png'; 
            
            screenImg.style.opacity = '0.2'; // אפקט כיבוי טלוויזיה
            setTimeout(() => {
                screenImg.src = newSrc;
                screenImg.style.opacity = '1';
                screenImg.style.transform = 'scale(1.03)'; // זום קטן ומגניב
            }, 100);
        });

        con.addEventListener('mouseleave', function() {
            screenImg.style.opacity = '0.2';
            setTimeout(() => {
                screenImg.src = defaultImage;
                screenImg.style.opacity = '0.85';
                screenImg.style.transform = 'scale(1)';
            }, 100);
        });
    });

    // מחזיר למסך דיפולט אם אין תמונה מתאימה לקונסולה
    screenImg.addEventListener('error', function() {
        if (!this.src.includes(defaultImage)) {
            this.src = defaultImage;
        }
    });
});
</script>

<?php require 'includes/footer.php'; ?>
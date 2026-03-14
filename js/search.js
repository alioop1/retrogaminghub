document.addEventListener('DOMContentLoaded', () => {

  const sl = document.createElement('div');
  sl.style.cssText = 'position:fixed;inset:0;pointer-events:none;z-index:9000;background:repeating-linear-gradient(0deg,rgba(0,0,0,.025) 0px,rgba(0,0,0,.025) 1px,transparent 1px,transparent 3px)';
  document.body.appendChild(sl);

  const input = document.getElementById('search');
  const items = document.querySelectorAll('.c-game-item');
  const noRes = document.getElementById('noResults');

  if (input) {
    input.addEventListener('input', () => {
      const q = input.value.trim().toLowerCase();
      let visible = 0;
      items.forEach(item => {
        const match = (item.dataset.name || '').includes(q) || q === '';
        item.style.display = match ? 'flex' : 'none';
        if (match) visible++;
      });
      if (noRes) noRes.style.display = visible > 0 ? 'none' : 'block';
    });
    input.addEventListener('keydown', e => {
      if(e.key === 'Escape'){ input.value=''; input.dispatchEvent(new Event('input')); }
    });
  }

  // --- TV + Console Video Logic ---
  const videoEl = document.getElementById('previewPlayer');
  let hoverTimeout;

  if (videoEl && window.innerWidth > 820) {
    items.forEach(item => {
      item.addEventListener('mouseenter', () => {
        const vidUrl = item.dataset.video;
        if (!vidUrl) return;

        hoverTimeout = setTimeout(() => {
          videoEl.src = vidUrl;
          videoEl.play().then(() => {
            // Fade the video in over the idle screen
            videoEl.classList.add('is-playing');
          }).catch(e => {});
        }, 150);
      });

      item.addEventListener('mouseleave', () => {
        clearTimeout(hoverTimeout);
        videoEl.classList.remove('is-playing');

        // Wait for CSS fade out before clearing src
        setTimeout(() => {
          if (!videoEl.classList.contains('is-playing')) {
            videoEl.pause();
            videoEl.removeAttribute('src');
            videoEl.load();
          }
        }, 300);
      });
    });
  }
});

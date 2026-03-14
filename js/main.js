document.addEventListener('DOMContentLoaded', () => {

  /* Dynamic left-bar color per console on hover */
  document.querySelectorAll('.con[data-color]').forEach(el => {
    const color = el.dataset.color;
    el.addEventListener('mouseenter', () => {
      el.style.setProperty('--brand1', color);
    });
    el.addEventListener('mouseleave', () => {
      el.style.removeProperty('--brand1');
    });
  });

  /* Glitch on brand name click */
  const brand = document.querySelector('.brand-name');
  if (brand) {
    brand.addEventListener('click', () => {
      brand.style.animationDuration = '0.3s';
      setTimeout(() => { brand.style.animationDuration = ''; }, 2000);
    });
  }

  /* Keyboard navigation for console list */
  const cons = Array.from(document.querySelectorAll('.con'));
  if (cons.length > 0) {
    let focusIdx = -1;
    document.addEventListener('keydown', e => {
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        focusIdx = Math.min(focusIdx + 1, cons.length - 1);
        cons[focusIdx].focus();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        focusIdx = Math.max(focusIdx - 1, 0);
        cons[focusIdx].focus();
      }
    });
    cons.forEach((el, i) => { el.addEventListener('focus', () => { focusIdx = i; }); });
  }

  /* Scanline overlay */
  const scanlines = document.createElement('div');
  scanlines.style.cssText = [
    'position:fixed','inset:0','pointer-events:none','z-index:9999',
    'background:repeating-linear-gradient(0deg,rgba(0,0,0,0.03) 0px,rgba(0,0,0,0.03) 1px,transparent 1px,transparent 3px)'
  ].join(';');
  document.body.appendChild(scanlines);

});

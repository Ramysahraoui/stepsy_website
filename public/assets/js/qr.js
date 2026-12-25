'use strict';
/* Draws the QR code here, so the secret never goes to another site. */
(() => {
  const box = document.querySelector('[data-qr]');
  const code = window.qrcode(0, 'M');
  code.addData(box.dataset.qr);
  code.make();
  const size = code.getModuleCount();
  let path = '';
  for (let y = 0; y < size; y++) for (let x = 0; x < size; x++) if (code.isDark(y, x)) path += `M${x + 4} ${y + 4}h1v1h-1z`;
  const make = (tag, attrs) => { const n = document.createElementNS('http://www.w3.org/2000/svg', tag); Object.entries(attrs).forEach(([k, v]) => n.setAttribute(k, v)); return n; };
  const svg = make('svg', { viewBox: `0 0 ${size + 8} ${size + 8}`, 'shape-rendering': 'crispEdges', 'aria-hidden': 'true' });
  svg.append(make('path', { d: path, fill: '#000' }));
  box.append(svg);
  box.hidden = false;
})();

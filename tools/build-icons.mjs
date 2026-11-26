// Builds app/webroot/dist/icons.svg (an SVG sprite) from lucide-static.
// Add a name here, run `npm run build:icons`, then use $this->Icon->svg('name').
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';

const names = [
  'house', 'plane', 'plane-takeoff', 'bed-double', 'car', 'building-2', 'settings', 'users', 'shield',
  'map-pin', 'hotel', 'plus', 'search', 'bell', 'menu', 'log-out', 'chevron-down', 'chevron-right',
  'chevron-left', 'x', 'clock', 'circle-check', 'circle-x', 'ban', 'calendar-x', 'circle-help',
  'calendar', 'calendar-days', 'fuel', 'tag', 'receipt', 'list', 'history', 'ellipsis', 'user',
  'arrow-right', 'sliders-horizontal', 'ticket', 'key-round', 'file-text', 'inbox', 'check',
  'arrow-left', 'sun', 'moon', 'layout-grid', 'circle-alert', 'eye', 'pencil', 'trash-2', 'download',
  'upload', 'refresh-cw', 'info', 'triangle-alert', 'list-checks', 'archive',
  'arrow-left-right', 'star', 'phone', 'mail', 'minus'
];

const out = names.map((n) => {
  const src = readFileSync(`node_modules/lucide-static/icons/${n}.svg`, 'utf8');
  const inner = src.replace(/^[\s\S]*?<svg[^>]*>/, '').replace(/<\/svg>\s*$/, '').trim();
  return `<symbol id="${n}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${inner}</symbol>`;
});

mkdirSync('app/webroot/dist', { recursive: true });
writeFileSync('app/webroot/dist/icons.svg',
  `<svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${out.join('')}</svg>\n`);
console.log(`icons.svg: ${names.length} symbols`);

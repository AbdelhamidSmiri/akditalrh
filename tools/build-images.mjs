// Builds responsive, compressed images into app/webroot/dist/img (committed).
// Source photographs stay in app/webroot/img. Run: npm run build:images
import sharp from 'sharp';
import { mkdirSync } from 'node:fs';

const out = 'app/webroot/dist/img';
mkdirSync(out, { recursive: true });

const jobs = [
  // Login visual: corridor photo of an Akdital clinic
  { src: 'app/webroot/img/bg-clinic.jpg', name: 'login', widths: [640, 1100], quality: 62 },
];

for (const job of jobs) {
  for (const w of job.widths) {
    const base = sharp(job.src).resize({ width: w, withoutEnlargement: true });
    await base.clone().webp({ quality: job.quality }).toFile(`${out}/${job.name}-${w}.webp`);
    await base.clone().jpeg({ quality: job.quality + 8, mozjpeg: true }).toFile(`${out}/${job.name}-${w}.jpg`);
  }
}
console.log('images built');

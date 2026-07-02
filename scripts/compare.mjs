// Pixel diff: prod_Y.png vs local_Y.png
import { createReadStream } from 'fs';
import { PNG } from './node_modules/pngjs/lib/png.js';
import pixelmatch from './node_modules/pixelmatch/index.js';
import { readFileSync, writeFileSync } from 'fs';

const positions = [0, 900, 1800, 2700, 3600];

for (const y of positions) {
  try {
    const img1 = PNG.sync.read(readFileSync(`/tmp/prod_${y}.png`));
    const img2 = PNG.sync.read(readFileSync(`/tmp/local_${y}.png`));
    const { width, height } = img1;
    const diff = new PNG({ width, height });
    const numDiff = pixelmatch(img1.data, img2.data, diff.data, width, height, { threshold: 0.15 });
    const pct = ((numDiff / (width * height)) * 100).toFixed(1);
    writeFileSync(`/tmp/diff_${y}.png`, PNG.sync.write(diff));
    console.log(`y=${y}: ${pct}% different  →  /tmp/diff_${y}.png`);
  } catch (e) {
    console.log(`y=${y}: skipped (${e.message})`);
  }
}

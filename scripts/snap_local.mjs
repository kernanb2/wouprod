// Capture localhost/wouprod/ at standard scroll positions
import { chromium } from './node_modules/playwright/index.mjs';

const browser = await chromium.launch({ headless: false });
const page = await browser.newPage();
await page.setViewportSize({ width: 1440, height: 900 });
await page.goto('http://localhost/wouprod/', { waitUntil: 'networkidle' });
await page.waitForTimeout(1000);

const positions = [0, 900, 1800, 2700, 3600];
for (const y of positions) {
  await page.evaluate(s => window.scrollTo(0, s), y);
  await page.waitForTimeout(400);
  await page.screenshot({ path: `/tmp/local_${y}.png` });
  console.log(`saved local_${y}.png`);
}
await browser.close();

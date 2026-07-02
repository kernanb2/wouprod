// Capture wou.edu at standard scroll positions
import { chromium } from './node_modules/playwright/index.mjs';

const browser = await chromium.launch({ headless: false });
const page = await browser.newPage();
await page.setViewportSize({ width: 1440, height: 900 });
await page.goto('https://wou.edu', { waitUntil: 'load', timeout: 30000 });
await page.waitForTimeout(3000);

const positions = [0, 900, 1800, 2700, 3600];
for (const y of positions) {
  await page.evaluate(s => window.scrollTo(0, s), y);
  await page.waitForTimeout(800);
  await page.screenshot({ path: `/tmp/prod_${y}.png` });
  console.log(`saved prod_${y}.png`);
}
await browser.close();

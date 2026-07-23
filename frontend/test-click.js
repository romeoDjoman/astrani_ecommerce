const puppeteer = require('puppeteer');

(async () => {
  const browser = await puppeteer.launch({ headless: "new" });
  const page = await browser.newPage();
  await page.goto('http://localhost:3000');
  
  // Wait for the products to load
  await page.waitForSelector('a[href^="/collection/"]');
  
  const hrefs = await page.$$eval('a[href^="/collection/"]', links => links.map(a => a.href));
  console.log("Found links:", hrefs);
  
  // Click the first product
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle0' }),
    page.click('a[href^="/collection/"]')
  ]);
  
  console.log("Navigated to:", page.url());
  
  await browser.close();
})();

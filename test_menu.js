const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  
  // Set mobile viewport
  await page.setViewportSize({ width: 375, height: 667 });
  
  // Navigate to the site
  await page.goto('http://localhost/mamatha/crimson-holiday/NEW/', { waitUntil: 'networkidle' });
  
  // Take screenshot of initial state
  await page.screenshot({ path: 'mobile_initial.png', fullPage: false });
  
  // Get hamburger button selector
  const hamburgerBtn = await page.$('#menuOpen');
  if (!hamburgerBtn) {
    console.log('ERROR: Hamburger button not found!');
  } else {
    console.log('Hamburger button found. Clicking...');
    await hamburgerBtn.click();
    await page.waitForTimeout(500); // Wait for animation
    
    // Take screenshot after clicking
    await page.screenshot({ path: 'mobile_menu_open.png', fullPage: false });
    
    // Check if menu overlay is visible
    const menuOverlay = await page.$('#menuOverlay');
    const isOpen = await menuOverlay.evaluate(el => {
      return el.classList.contains('open');
    });
    
    console.log('Menu overlay open class:', isOpen);
  }
  
  await browser.close();
})();

# Mobile Menu - Complete Debug Guide

## Step-by-Step Testing

### 1. Open DevTools Inspector
```
Press: F12 (Windows/Linux) or Cmd+Option+I (Mac)
```

### 2. Go to Mobile View
```
Press: Ctrl+Shift+M (Windows) or Cmd+Shift+M (Mac)
Or: DevTools > Toggle device toolbar
```

### 3. Set Mobile Dimensions
```
Device: Select "Samsung Galaxy S8+" (360x740)
Or: Manually set to 360px width
```

### 4. Reload Page
```
Press: Ctrl+R or Cmd+R
```

### 5. Check Navbar Visibility

#### What You Should See:
- ✓ Dark semi-transparent bar at top (navbar)
- ✓ Logo on left side (smaller on mobile)
- ✓ Hamburger menu (☰) on right side
- ✓ Search icon (magnifying glass) next to hamburger

#### If Navbar is NOT Visible:

**Debug Step 1: Check Element in Inspector**
```javascript
// Right-click navbar area and select "Inspect"
// Should show: <nav class="ch-navbar" id="chNavbar">

// Check computed styles for:
- position: fixed ✓
- top: 0 ✓
- z-index: 9999 ✓
- background: rgba(13,13,13,0.95) ✓ (or var(--ink))
- display: flex ✓
```

**Debug Step 2: Check Navbar in Console**
```javascript
// Open DevTools Console (F12 > Console tab)
// Paste and run:

const navbar = document.getElementById('chNavbar');
console.log('Navbar exists:', !!navbar);
console.log('Navbar visible:', window.getComputedStyle(navbar).display);
console.log('Navbar position:', window.getComputedStyle(navbar).position);
console.log('Navbar z-index:', window.getComputedStyle(navbar).zIndex);
console.log('Navbar background:', window.getComputedStyle(navbar).background);
```

**Debug Step 3: Force Navbar Display**
```javascript
// If navbar is still not visible, run this in console:

document.getElementById('chNavbar').style.cssText = `
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  right: 0 !important;
  width: 100% !important;
  z-index: 9999 !important;
  padding: 10px 12px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  background: rgba(13,13,13,0.95) !important;
`;
```

If this shows the navbar, then CSS is the issue.

### 6. Check Hamburger Button

#### If Hamburger NOT Visible:
```javascript
// In console, check if button exists:
const btn = document.getElementById('menuOpen');
console.log('Hamburger button exists:', !!btn);
console.log('Button display:', window.getComputedStyle(btn).display);
console.log('Button visibility:', window.getComputedStyle(btn).visibility);

// Force button visibility:
document.getElementById('menuOpen').style.cssText = `
  display: flex !important;
  background: none !important;
  border: none !important;
  color: #f5ede0 !important;
  cursor: pointer !important;
  padding: 6px !important;
`;
```

### 7. Test Menu Click

**Step 1: Click Hamburger Button**
```
Click the ☰ button in top-right corner
```

**Expected Result:**
```
✓ Full-screen overlay appears
✓ Menu items visible (Home, About, Domestic, etc.)
✓ Black background covers entire screen
✓ Close button (X) visible in top-right
```

**If Menu Doesn't Open:**
```javascript
// Check if click handler exists:
const menuBtn = document.getElementById('menuOpen');
console.log('Click listeners attached:',
  getEventListeners(menuBtn).click ? 'YES' : 'NO'
);

// Manually open menu:
document.getElementById('menuOverlay').classList.add('open');
```

### 8. Check Menu Overlay

```javascript
// In console:
const overlay = document.getElementById('menuOverlay');
console.log('Overlay exists:', !!overlay);
console.log('Overlay has "open" class:', overlay.classList.contains('open'));
console.log('Overlay display:', window.getComputedStyle(overlay).display);
console.log('Overlay opacity:', window.getComputedStyle(overlay).opacity);
console.log('Overlay visibility:', window.getComputedStyle(overlay).visibility);
```

### 9. Test Close Button

**Step 1: Click the X Button**
```
Click the ✕ button in top-right of menu
```

**Expected Result:**
```
✓ Menu disappears
✓ Page returns to normal view
```

**If Menu Doesn't Close:**
```javascript
// Manually close menu:
document.getElementById('menuOverlay').classList.remove('open');
```

## Common Issues & Solutions

### Issue 1: Navbar Not Visible at All

**Cause:** CSS media query not applying, or conflicting styles

**Solution:**
1. Hard refresh: `Ctrl+Shift+R`
2. Clear cache: DevTools > Application > Clear storage
3. Check CSS file is loading:
   - DevTools > Network tab
   - Refresh page
   - Look for `style.css` - should show 200 status
4. Check CSS syntax:
   - DevTools > Sources > css/style.css
   - Look for syntax errors (usually red indicators)

### Issue 2: Hamburger Button Not Visible

**Cause:** Button hidden by Bootstrap classes or CSS

**Solution:**
1. Check navbar width: Should be 100%
2. Check nav-right display: Should be `flex`
3. Check hamburger-btn display: Should be `flex`
4. Run force display code from Debug Step 3 above

### Issue 3: Menu Doesn't Open

**Cause:** JavaScript not executing, or event listener not attached

**Solution:**
1. Check if jQuery is loaded:
   ```javascript
   console.log('jQuery loaded:', typeof $ === 'function');
   ```
2. Check main.js loaded:
   - DevTools > Network > Filter "js"
   - Look for `main.js` - should show 200 status
3. Check for JavaScript errors:
   - DevTools > Console
   - Look for red errors
4. Manually trigger menu:
   ```javascript
   document.getElementById('menuOverlay').classList.add('open');
   ```

### Issue 4: Menu Overlay Behind Other Elements

**Cause:** Z-index conflict

**Solution:**
1. Check overlay z-index:
   ```javascript
   console.log('Overlay z-index:', 
     window.getComputedStyle(document.getElementById('menuOverlay')).zIndex
   );
   ```
   Should be: `10000` or higher
2. Force higher z-index:
   ```javascript
   document.getElementById('menuOverlay').style.zIndex = '99999';
   ```

## Testing on Real Devices

### iPhone
1. Open Safari
2. Navigate to: `http://localhost/mamatha/crimson-holiday/NEW/`
3. Check navbar is visible
4. Tap hamburger menu
5. Verify menu opens/closes

### Android
1. Open Chrome/Firefox
2. Navigate to: `http://localhost/mamatha/crimson-holiday/NEW/`
3. Check navbar is visible
4. Tap hamburger menu
5. Verify menu opens/closes

## Alternative Testing Method

If mobile testing isn't working, test the minimal page:
```
http://localhost/mamatha/crimson-holiday/NEW/navbar-test.php
```

This is a simplified version with just the hamburger menu. If this works, then the issue is in the main CSS/JS conflicts.

## CSS Reset If Needed

If nothing works, add this to your CSS to reset navbar:

```css
/* NUCLEAR OPTION - Force all navbar styles */
nav.ch-navbar {
  position: fixed !important;
  top: 0 !important;
  left: 0 !important;
  right: 0 !important;
  width: 100% !important;
  height: auto !important;
  z-index: 9999 !important;
  background: rgba(13,13,13,0.95) !important;
  padding: 10px 12px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  box-sizing: border-box !important;
}

nav.ch-navbar .nav-right {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
}

nav.ch-navbar .hamburger-btn {
  display: flex !important;
  background: none !important;
  border: none !important;
  cursor: pointer !important;
  padding: 6px !important;
  color: #f5ede0 !important;
}

nav.ch-navbar .hamburger-btn span {
  width: 20px !important;
  height: 2px !important;
  background: #f5ede0 !important;
  margin: 2px 0 !important;
  display: block !important;
}
```

## Files to Check

1. **css/style.css** - Main styles
   - Verify navbar CSS
   - Check media queries
   - Look for syntax errors

2. **js/main.js** - Menu functionality
   - Check if file loads
   - Verify jQuery ready function
   - Check event listeners

3. **menu.php** - HTML structure
   - Verify IDs: `menuOpen`, `menuOverlay`, `menuCloseBtn`
   - Check class names match CSS

4. **head.php** - CSS loading order
   - Verify all CSS files load
   - Check viewport meta tag

## When All Else Fails

Reload the test page:
```
http://localhost/mamatha/crimson-holiday/NEW/navbar-test.php
```

If the minimal version works, then issue is CSS/JS conflicts in main site.
If minimal version doesn't work, then issue is JavaScript not loading.

## Quick Links

- **Main Site:** http://localhost/mamatha/crimson-holiday/NEW/
- **Navbar Test:** http://localhost/mamatha/crimson-holiday/NEW/navbar-test.php
- **Mobile Test:** http://localhost/mamatha/crimson-holiday/NEW/mobile-test.html

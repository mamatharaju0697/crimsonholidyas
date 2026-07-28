# Crimson Holidays — Admin Panel Plan

## Project Overview

**Crimson Holidays** is a PHP-based luxury travel website running on XAMPP.  
This document outlines the plan to add a file-based admin panel (no MySQL required).

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x |
| Frontend | Bootstrap 5 (Plain) |
| Data Storage | JSON files (no database) |
| Server | XAMPP (Apache + PHP) |
| Auth | PHP Sessions + bcrypt |

---

## Folder Structure (to be created)

```
NEW/
├── admin/                        ← All admin panel files
│   ├── config.php                ← Admin credentials & path constants
│   ├── auth.php                  ← Session guard (included by every page)
│   ├── login.php                 ← Admin login form
│   ├── logout.php                ← Destroy session, redirect
│   ├── index.php                 ← Dashboard (stats overview)
│   ├── packages.php              ← List all tour packages
│   ├── package-edit.php          ← Add / Edit package form
│   ├── package-delete.php        ← Delete package (POST handler)
│   ├── bookings.php              ← View all inquiries / bookings
│   ├── booking-view.php          ← View single booking + update status
│   ├── media.php                 ← Upload images, view & delete
│   ├── content.php               ← Edit site content (hero, intro text)
│   └── admin.css                 ← Sidebar layout & card styles
│
├── data/                         ← JSON data storage (not accessible via browser)
│   ├── packages.json             ← Tour package records
│   ├── bookings.json             ← Inquiry / booking submissions
│   ├── content.json              ← Editable site text blocks
│   └── .htaccess                 ← Deny direct browser access
│
├── uploads/                      ← Admin-uploaded images
│
├── submit-booking.php            ← Public form handler → writes to bookings.json
├── index.php                     ← (existing) Will use content.json for text
├── package-list.php              ← (existing) Will loop over packages.json
└── package-details.php           ← (existing) Will load package by ?id=
```

---

## Admin Panel Modules

### 1. Authentication
- Login page with username + password form
- Password stored as bcrypt hash in `admin/config.php`
- Session set on successful login; all admin pages check session via `auth.php`
- Logout destroys session and redirects to login

**Default credentials:**
```
Username: admin
Password: password   (change this before going live!)
```

---

### 2. Dashboard (`admin/index.php`)
Shows a quick overview:
- Total tour packages
- Total booking inquiries (with count of "new" unread ones)
- Total uploaded media files
- Table of the 5 most recent bookings

---

### 3. Package Manager

| File | Purpose |
|------|---------|
| `admin/packages.php` | Table listing all packages with Edit / Delete buttons |
| `admin/package-edit.php` | Form to add a new package or edit an existing one |
| `admin/package-delete.php` | Deletes package by ID, rewrites `packages.json` |

**Package fields:**
- Title, Region, Duration, Price
- Cover image (select from uploads or enter path)
- Highlights (comma-separated list)
- Description (textarea)
- Itinerary (day-by-day, added dynamically)

**Data stored in:** `data/packages.json`

---

### 4. Bookings / Inquiries Manager

| File | Purpose |
|------|---------|
| `admin/bookings.php` | Table of all inquiries with status badge (New / Read / Responded) |
| `admin/booking-view.php` | Full detail view + button to change status |

**Inquiry fields collected from public form:**
- Name, Email, Phone
- Package interested in
- Travel dates, No. of travellers
- Message

**Data stored in:** `data/bookings.json`

---

### 5. Media Manager (`admin/media.php`)
- Upload images (JPG, PNG, WEBP — max 5 MB)
- Filenames randomised on upload to prevent conflicts
- Thumbnail grid of all files in `uploads/`
- Delete button per image

---

### 6. Content Editor (`admin/content.php`)
Edit key text blocks used across the public site:

| Key | Where it appears |
|-----|----------------|
| `hero_tag` | Homepage hero tag line |
| `hero_title_line1` | Homepage hero title (line 1) |
| `hero_title_line2` | Homepage hero title (line 2, italic) |
| `hero_subtitle` | Homepage hero subtitle |
| `intro_heading` | "Who We Are" section heading |
| `intro_body` | "Who We Are" section body text |

**Data stored in:** `data/content.json`

---

## Public Site Integration

After admin panel is built, these public files get updated:

| File | Change |
|------|--------|
| `index.php` | Reads `content.json` for hero and intro text |
| `package-list.php` | Reads `packages.json` to render package cards dynamically |
| `package-details.php` | Reads single package by `?id=` from `packages.json` |
| `submit-booking.php` | New file — receives inquiry form POST, appends to `bookings.json` |

---

## Security Measures

- bcrypt password hashing (never plain text)
- PHP session-based auth on every admin page
- File uploads: whitelist MIME types + extensions only
- Filenames sanitised and randomised on upload
- All user input escaped with `htmlspecialchars()` before display
- CSRF token on every POST form
- `data/.htaccess` blocks direct browser access to JSON files

---

## Build Order (Step by Step)

1. Create folders: `admin/`, `data/`, `uploads/`
2. Create `data/.htaccess` (deny all)
3. Create `data/packages.json`, `data/bookings.json`, `data/content.json` (empty/seed)
4. Create `admin/config.php` — credentials + constants
5. Create `admin/auth.php` — session guard
6. Create `admin/login.php` + `admin/logout.php`
7. Create `admin/admin.css` — sidebar layout
8. Create `admin/index.php` — dashboard
9. Create `admin/packages.php` + `package-edit.php` + `package-delete.php`
10. Create `admin/bookings.php` + `booking-view.php`
11. Create `admin/media.php`
12. Create `admin/content.php`
13. Create `submit-booking.php` (public form handler)
14. Update `index.php`, `package-list.php`, `package-details.php`

---

## How to Access

Once built, visit:
```
http://localhost/mamatha/crimson-holiday/NEW/admin/login.php
```

Log in with the admin credentials defined in `admin/config.php`.

---

## Notes

- All data is stored in JSON files — no database setup needed
- Works entirely on XAMPP with no additional PHP extensions
- To change the admin password: generate a new hash with `password_hash('newpassword', PASSWORD_BCRYPT)` and update `admin/config.php`

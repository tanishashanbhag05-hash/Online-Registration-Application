# Horizon Institute of Technology — Online Registration Portal

A complete **HTML5, CSS3, JavaScript, jQuery, and PHP** online student application and registration web application designed for **Programming Assignment-2**.

## Features
- **Midnight Cobalt & Warm Copper Theme**: Responsive 2-column layout with sticky progress rail, modern typography (`Outfit`, `Plus Jakarta Sans`, `JetBrains Mono`), and high-contrast accessible form controls.
- **Interactive jQuery Validation (`js/app.js`)**:
  - Real-time validation on `blur`, `change`, and `input` for all 20 fields across 4 sections.
  - Live section completion tracker (`0%`–`100%`) and section checkmarks.
  - Remarks character counter (`0 / 500`), Guidelines popover (`Form Guide`), and accessible error summary banner.
- **PHP Server-Side Processing & Receipt (`process.php`)**:
  - Sanitizes and re-validates all submitted data server-side.
  - Generates a unique Application Reference ID (`HIT-YYYY-XXXXXX`) and submission timestamp.
  - Displays a formatted, printable confirmation receipt with **Print Receipt** and **Save as PDF** buttons.

## Local Testing
If PHP is installed on your system:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000/index.php` in your browser.

## Cloud Hosting Options

### Option 1: InfinityFree (Free PHP Shared Hosting — like `lovestoblog.com`)
1. Create a free account at [infinityfree.com](https://www.infinityfree.com/) and create a hosting account / subdomain.
2. Open the **File Manager** (or connect via FTP) and navigate to the `htdocs/` folder.
3. Upload all project files (`index.php`, `process.php`, `.htaccess`, `css/`, and `js/`) into `htdocs/online-registration/` (or directly in `htdocs/`).
4. Visit `https://your-subdomain.lovestoblog.com/online-registration/index.php`.

### Option 2: Render (Docker + PHP Cloud Hosting)
1. Push this folder to a GitHub repository.
2. On [render.com](https://render.com/), click **New + -> Web Service** and connect your repository.
3. Select **Docker** as the Runtime (Render will automatically detect the included `Dockerfile`).
4. Deploy on the Free instance type and open the generated `.onrender.com` URL.

# Greenwood Publishing Group

A professional website for Greenwood Publishing Group, providing comprehensive book publishing, editing, marketing, and illustration services to authors. This project is a static website built with HTML, CSS, and JavaScript, while its form submissions are handled by a PHP backend using PHPMailer.

## Features
- Fully responsive static pages (HTML5, CSS3).
- Integrated third-party plugins like slick-carousel for sliders, fancybox for popups, and AOS for scroll animations.
- Dynamic backend form submission via PHP and PHPMailer for Contact Us and other lead generation forms.
- Vercel-ready with clean URLs configuration `vercel.json` to handle extensionless `.html` links seamlessly.

## Technologies Used
- **Frontend**: HTML, CSS, JavaScript (jQuery 3.6.3), Bootstrap 5.0.2
- **Backend**: PHP (for form endpoints)
- **Email Delivery**: PHPMailer

## Project Structure
- `*.html` - Static frontend web pages (e.g., `index.html`, `about-us.html`, etc.)
- `assets/` - Contains CSS files, custom scripts, fonts, and images.
- `vendor/` - Composer dependencies, specifically PHPMailer for handling the email form submissions.
- `contact_form.php` & `submit_form.php` - Backend endpoints for processing form submissions via SMTP.
- `vercel.json` - Configuration for Vercel deployment specifying `cleanUrls`.

## How to Run Locally

### Frontend (Static Site)
To view the static website locally without submitting forms, you can use any local web server, for instance:
```bash
npx serve .
# or
python -m http.server
```

### Backend (Forms)
Since the forms rely on PHP, you need a PHP server (like XAMPP, WAMP, or `php -S`) to test form submissions locally:
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000` in your browser.

## Deployment Notes
- **Vercel**: The frontend HTML/CSS/JS files are ready to be deployed directly to Vercel as a static site. The `vercel.json` enables clean URLs so navigating to `/about-us` automatically resolves to `/about-us.html`.
- **Form Endpoints**: Vercel does not support PHP execution natively. The contact and submission forms will require the PHP backend to be hosted on a PHP-capable server, or the logic in `submit_form.php` must be rewritten as Serverless Functions (JS/TS) or directed to a service like Formspree.

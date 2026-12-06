# InternApply — Student Internship Application Portal

A full-stack web application built for **Web Programming Lab Assignment 2** using **HTML5, CSS3, JavaScript, jQuery, and PHP 8.3** (XAMPP / Apache).

## Project Overview

**InternApply** is a responsive online internship application portal where students enter their personal, academic, technical, and preference details, receive real-time client-side validation, submit via HTTP `POST` to a PHP 8+ backend, and view a formatted, printable application confirmation document with a unique reference number.

This portal is intentionally **stateless**: submitted data is validated, sanitized, and rendered in the confirmation response without persisting student records or files to a database or temporary storage.

## Technologies Used

- **HTML5**: Semantic, accessible form structure (`<header>`, `<main>`, `<article>`, `<section>`, `<dl>`, `aria-*` attributes)
- **CSS3**: Custom design system with CSS variables, responsive Grid/Flexbox layouts, interactive pill checkboxes, radio cards, subtle transitions, and `@media print` rules for clean document printing
- **JavaScript & jQuery 3.7.1**: Real-time field validation, live character counter, skill selection counters, completion progress bar, smooth scroll-to-error, and form reset
- **PHP 8+**: Server-side validation, input normalization, XSS-safe output escaping (`htmlspecialchars`), unique reference number generation (`random_bytes`), and confirmation rendering

## Folder Structure

```text
InternApply/
├── public/
│   ├── index.php                  # Application portal entry point (renders the form)
│   ├── submit.php                 # POST handler: validates, sanitizes, & renders confirmation
│   └── assets/
│       ├── css/
│       │   └── styles.css         # Responsive UI styles & @media print rules
│       └── js/
│           └── app.js             # jQuery client-side validation & interactive UX
├── src/
│   ├── ApplicationValidator.php   # Shared options, server-side validator, sanitizer, & ref generator
│   └── views/
│       └── application_form.php   # Shared HTML5/PHP form template
└── README.md                      # Project documentation
```

## How PHP Processes Form Submissions

1. **Client-Side Pre-Validation (`public/assets/js/app.js`)**:
   - jQuery validates all required fields, email format, mobile number (10–15 digits), date of birth age range, CGPA (`0.00`–`10.00`), at least one skill per technical category, work mode, reason length (`30`–`1000` chars), and optional GitHub/LinkedIn URLs.
   - Inline errors appear next to each field without relying on browser `alert()` dialogs.
2. **HTTP `POST` to `public/submit.php`**:
   - Non-`POST` requests to `/submit.php` are redirected back to `/index.php`.
   - `ApplicationValidator::validate($_POST)` re-validates and normalizes every field on the server.
3. **Validation Failure (HTTP 422)**:
   - If any field fails server-side validation, `submit.php` re-renders `src/views/application_form.php` with HTTP `422` status, preserving sanitized user inputs and displaying per-field server errors.
4. **Validation Success**:
   - `ApplicationValidator::generateReferenceNumber()` generates a unique reference ID (e.g., `IA-2026-A3F91C`).
   - All output is escaped with `ApplicationValidator::escape()` (`htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`) before rendering the printable confirmation sheet.
   - Clicking **Print Application** invokes `window.print()`, where `@media print` hides the header, footer, and action buttons so only the formatted application record is printed.

## How to Run Locally with XAMPP

1. Place the `InternApply` folder inside `C:\xampp\htdocs\`.
2. Open **XAMPP Control Panel** and start **Apache**.
3. Open `http://localhost/InternApply/public/index.php` in your browser.

### Alternative: Using PHP 8+ Built-in Server

```bash
php -S localhost:8000 -t public
```

Then open `http://localhost:8000` in your browser.

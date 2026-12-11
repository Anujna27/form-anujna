# Online Student Registration Form

A simple, minimal web application for an online Student Registration Form built using **HTML5**, **CSS3**, **JavaScript**, **jQuery**, and **PHP**.

## Project Structure

```text
student-registration/
├── index.html      # Student registration form
├── process.php     # Server-side POST handler and result display page
├── style.css       # Minimal white/blue stylesheet
├── script.js       # JavaScript validation and jQuery interactions
└── README.md       # Setup and PHP cloud hosting instructions
```

## How Technologies Are Used

- **HTML5 (`index.html`):** Structures the semantic `<form>` with inputs for Full Name, Date of Birth, Gender (radio buttons), Email, Mobile Number, Course and Year dropdowns, Address, and Hobbies (checkboxes), submitting via `method="POST"`.
- **CSS3 (`style.css`):** Provides a clean white layout, dark grey text, a muted blue accent (`#2c5282`), thin borders, and responsive mobile rules.
- **JavaScript (`script.js`):** Validates required fields, email format, and 10-digit mobile numbers on the client side before submission.
- **jQuery (`script.js`):** Toggles the Hobbies section visibility, clears validation errors on Reset, and asks for user confirmation before submitting the form.
- **PHP (`process.php`):** Receives `$_POST` data, performs server-side validation, escapes all output using `htmlspecialchars()` to prevent HTML injection, and renders a formatted summary table.

## Running Locally with PHP's Built-in Server

> **Note:** GitHub Pages only hosts static HTML/CSS/JS files and **cannot execute PHP**. Use PHP locally or a PHP-enabled host.

1. Install PHP (or XAMPP/WAMP/Laragon).
2. Open a terminal inside the project folder (`D:\web-ass-2`) and run:
   ```bash
   php -S localhost:8000
   ```
3. Open `http://localhost:8000` in your browser.

## Deploying to Free PHP Cloud Hosting

You can deploy these files to a free PHP-supported host such as **InfinityFree** or **000webhost / Hostinger Free / Render (Docker PHP)**:

1. Create a free account on a PHP hosting provider (for example, [InfinityFree](https://www.infinityfree.com/)).
2. Create a new hosting account/subdomain and open the **File Manager** (or connect via FTP).
3. Upload `index.html`, `process.php`, `style.css`, and `script.js` into the `htdocs/` (or `public_html/`) directory.
4. Visit the subdomain URL provided by the host (for example, `https://your-site-name.epizy.com/`) to access the live form and test PHP submission.

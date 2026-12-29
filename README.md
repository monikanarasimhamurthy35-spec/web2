# Student Online Registration Form

VTU BCSL504 Web Technology Lab project: a responsive student application form using HTML5, CSS3, JavaScript, jQuery and PHP. The form validates the entered details in the browser, then PHP validates them again and displays the submitted data in a result page. No database is used.

## Project structure

```text
Student-Registration-Form/
├── index.php
├── process.php
├── css/
│   └── style.css
├── js/
│   └── script.js
└── README.md
```

## Requirements

- PHP 7.4 or newer (PHP 8.x recommended)
- A modern browser
- Internet access for the jQuery 3.7.1 CDN included in `index.php`

## Run locally

1. Install PHP or use a local PHP bundle such as XAMPP.
2. Open a terminal in this project folder.
3. Start PHP's development server:

   ```sh
   php -S localhost:8000
   ```

4. Open `http://localhost:8000` in a browser.
5. Fill in the required fields, select the declaration, and submit. PHP displays the result at `process.php`.

The built-in PHP server is for local development and demonstrations, not production hosting. If using XAMPP, place the folder under `htdocs` and visit `http://localhost/Student-Registration-Form/`.

## Validation and safe output

- JavaScript and jQuery check required fields, email format, Indian mobile number, six-digit Indian PIN code, date of birth, and declaration.
- `process.php` repeats validation on the server because browser checks can be bypassed.
- PHP escapes displayed values with `htmlspecialchars()` before rendering them.
- Submitted information is only displayed in the response; it is not saved to a database or file.

## Host online with PHP

1. Choose a hosting provider that explicitly supports PHP (for example, InfinityFree). GitHub Pages alone cannot run PHP.
2. Create/activate a hosting account and a website or subdomain using the provider's control panel.
3. Open its file manager or connect with its provided FTP credentials using an FTP client.
4. Upload the project contents into the website's document root (commonly `htdocs` or `public_html`). Keep the `css` and `js` directories in the same locations.
5. If uploading a ZIP, extract it so `index.php` sits directly in the document root or in the intended project subfolder. Avoid an accidental extra nested folder.
6. Visit the site's HTTPS URL, open the form, and submit a valid test entry.
7. Confirm that the result page displays the submitted values and that invalid submissions are rejected.
8. Remove test data from your browser history where appropriate; this demonstration does not store submissions server-side.

Hosting dashboards vary, so use the provider's current file-upload and domain setup instructions. Do not upload secrets or real personal information for a classroom demo.

## Lab report screenshot checklist

1. Registration form header and personal-details section on desktop.
2. Academic details, address and declaration sections (scroll if needed).
3. Responsive form at a narrow/mobile viewport.
4. Client-side validation showing a required-field or invalid-email message.
5. Successful PHP result page showing the entered information.
6. Optional: server-side validation error page for an invalid direct POST.

Use fictional student information in screenshots.

## Practical / viva summary

This project collects personal, academic and address information in a semantic HTML form. CSS provides the responsive layout and visual styling. jQuery handles browser-side validation and shows field-level messages; PHP receives the form with the POST method, validates it again, escapes values for safe HTML output, and renders a confirmation page. The demonstration uses no database.

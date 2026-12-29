# Online Student Application Form

**Course:** BCS504L Web Technology Lab - Part B  
**Student Name:** Thakshashree S C  
**USN:** 4PM24CS164  

---

## Aim

To design and develop a responsive **Online Student Application / Registration Form** using **HTML, CSS, JavaScript, jQuery, and PHP** that validates student input on both the client side and server side, and displays the submitted application details in a neatly formatted, printable browser summary using PHP and store the submitted details in MySQL database. 

---

## Tools & Technologies Used

- **HTML5** – Semantic structure (`header`, `main`, `section`, `footer`), accessible labels, and native HTML5 validation attributes
- **CSS3** – Custom responsive plum/indigo and lavender theme, white card layout, rounded corners, soft shadows, and `@media print` styling (no frameworks like Bootstrap)
- **JavaScript** – Client-side helper logic and HTML5 `invalid` event handling
- **jQuery (CDN)** – Form card fade-in animation, input focus highlight, live character count, selected skills count, and inline validation with error messages
- **PHP** – POST request handling, server-side validation, XSS protection (`htmlspecialchars()`), Application ID generation, submission timestamp (`date()`), and formatted output table
- **Database:** MySQL is used to store the submitted form details. Database credentials in submit.php are replaced with placeholders for security 

---

## Project File Structure

```text
4PM24CS164_Thakshashree_SC_BCS504L_PartB/
├── index.php        # Student application/registration form
├── submit.php       # Server-side validation & formatted submission summary and MySQL database storage.
├── css/
│   └── style.css    # Responsive plum/indigo & lavender styles + print CSS
├── js/
│   └── script.js    # Client-side validation & jQuery interactive effects
└── README.md        # Project documentation
```

---

## Features Implemented

### Form (`index.php`)
- **Personal Details:** Full Name (alphabets & spaces only, required), USN (format like `4PM24CS164`, required), Email (required), Phone Number (exactly 10 digits starting with 6–9, required), Date of Birth (not a future date, required), Gender (radio, required), Address (required)
- **Academic Details:** Course (dropdown), Semester (1–8, required), Section (A/B/C, required), CGPA (0–10, step `0.01`)
- **Application Details:** Internship / Course Applying For, Skills checkboxes with live selected count, Mode (Online/Offline/Hybrid), "Why do you want to apply?" textarea with live character count, optional Resume PDF input (displays file name only; file is not stored), Declaration checkbox (required)
- Buttons: **Submit Application** and **Reset Form**

### Validation & Effects (`js/script.js`)
- Combined HTML5 + JavaScript + jQuery validation
- Restricts Full Name to alphabets/spaces and Phone Number to digits (max 10)
- Displays inline red error messages below invalid fields and prevents submission
- jQuery effects: card fade-in on load, focus highlight on fields, live character counter (`0 / 500`), live selected skills count (`0 of 7 selected`), and selected resume file name preview

### Submission Display (`submit.php`)
- Accepts only `POST` requests; direct access shows **"Please fill the form first"** with a link to `index.php`
- Performs server-side validation for required fields, USN, email, phone, DOB, CGPA, PDF extension, and declaration
- Uses `htmlspecialchars()` on every displayed value to prevent XSS
- Generates a unique Application ID (e.g., `APP202612301234`) and displays the submitted date & time using PHP `date()`
- Displays **Personal Details**, **Academic Details**, and **Application Details** in formatted tables with skill badges
- Shows `"Not selected"` if no skill is chosen and `"Not uploaded"` if no resume is selected
- Includes **Print Application** (`window.print()`) with clean print CSS and **Fill Another Form** link

---

## How to Run Locally Using XAMPP

1. Install **XAMPP** (with Apache and PHP enabled) if not already installed.
2. Copy the project folder `4PM24CS164_Thakshashree_SC_BCS504L_PartB` into XAMPP's `htdocs` directory:
   ```text
   C:\xampp\htdocs\4PM24CS164_Thakshashree_SC_BCS504L_PartB
   ```
3. Open the **XAMPP Control Panel** and click **Start** next to **Apache** and **MySQL**. Create the database and table, then update the database credential's in submit.php.
4. Open a web browser and visit:
   ```text
   http://localhost/4PM24CS164_Thakshashree_SC_BCS504L_PartB/index.php
   ```
5. Fill out the form and click **Submit Application** to view the PHP-rendered summary.

---

## Hosting Note

> **Important:** Because this project uses **PHP** (`index.php` and `submit.php`) for server-side processing, **hosting requires PHP support**. **GitHub Pages will NOT work**, as GitHub Pages only hosts static files (HTML, CSS, JS) and cannot execute PHP scripts. Use a PHP-capable host (such as InfinityFree or another Apache/PHP hosting provider) or run it locally via XAMPP.

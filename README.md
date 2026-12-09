# MAMA Coco's Website

MAMA Coco's is a PHP and MySQL business website for coconut raw-material sourcing and export inquiries, built for local XAMPP installation and future deployment.

## Features
- Public B2B website with product catalog and quotation form
- Responsive design using Bootstrap 5 and custom CSS
- Admin dashboard with login, product management, and inquiry review
- MySQL database schema for products, quotations, and contact messages
- Secure PHP session handling and CSRF protection

## Local Setup in XAMPP

### 1. Install XAMPP
- Download and install XAMPP from the official website.
- Start the Apache and MySQL services from the XAMPP control panel.

### 2. Place the project in htdocs
- Copy the entire `mama-cocos` project folder into:
  `C:\xampp\htdocs\`
- If the folder name is `MAMA`, use the exact folder name matching your local path or adjust the site URL accordingly.

### 3. Import the database
- Open `http://localhost/phpmyadmin`
- Create a database named `mama_cocos_db`
- Import the SQL file from `database/mama_cocos.sql`

### 4. Configure database connection
- Create a file named `config/local.php` with your local credentials:

```php
<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'mama_cocos_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

- Keep this file local and do not commit it to public repositories.

### 5. Create the first admin user
Open a PHP shell or run the following SQL manually in phpMyAdmin after importing the schema:

```sql
INSERT INTO admins (username, password_hash, email, role, created_at)
VALUES (
  'admin',
  '$2y$10$abcdefghijklmnopqrstuv',
  'admin@example.com',
  'admin',
  NOW()
);
```

Then set a real password using PHP:

```php
<?php
$password = 'YourStrongPassword123!';
echo password_hash($password, PASSWORD_DEFAULT);
```

Finally, update the row in the `admins` table to the generated hash.

### 6. Open the website
Visit:
`http://localhost/mama-cocos/`

Admin login:
`http://localhost/mama-cocos/admin/login.php`

## Admin Access
- Login using the administrator username and password you created.
- Use the dashboard to review quotations, add/edit products, and manage site settings.

## Important Notes
- Business contact details are configured in the admin settings panel; product specs should be reviewed before publishing live.
- Product records are sample/demo data and should be reviewed before publishing live.
- Do not expose admin credentials in public code or the repository.

## Email Configuration
Quotation notifications use PHPMailer and Gmail SMTP. To enable delivery:
1. Run `composer install` in the project directory.
2. Enable 2-Step Verification on the Gmail account and create a Google App Password.
3. Put the Gmail address in `MAIL_SMTP_USERNAME` and the App Password in `MAIL_SMTP_PASSWORD` in `config/local.php`. The notification recipient defaults to `mamacocos1026@gmail.com` in `MAIL_TO_EMAIL`.
4. Submit a test quotation and confirm it arrives. Requests are saved in the database even if email delivery is unavailable.

Never use your regular Gmail password or commit `config/local.php` to source control.

## Deployment Guidance
For a live hosting provider:
1. Upload the project files to the web root.
2. Create a MySQL database on the hosting provider.
3. Import the SQL schema.
4. Create `config/local.php` on the server with production database credentials.
5. Secure the admin area with HTTPS and a strong password.
6. Protect the `admin/` folder with server-side access restrictions if needed.

## Troubleshooting
- Database connection errors: verify MySQL is running, credentials match, and the database exists.
- Missing images: ensure image paths are valid and the `uploads/products` directory is writable.
- Incorrect project URL: confirm the folder is inside `htdocs` and the website is accessed through the correct local path.
- Admin login fails: check the stored `password_hash` and verify the username exists.

## Project structure
- `index.php` - public homepage
- `about.php` - company overview
- `products.php` - catalog and search
- `product-details.php` - detailed product page
- `request-quote.php` - quotation form
- `contact.php` - public contact page
- `admin/` - secure administrator area
- `config/` - database connection and local configuration
- `database/mama_cocos.sql` - MySQL schema and demo data
- `assets/` - CSS and JavaScript files
- `uploads/` - product uploads

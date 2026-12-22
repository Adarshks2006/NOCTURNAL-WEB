# NOCTURNAL — Web Development · Digital Experiences

A responsive freelance web-development website built with HTML, CSS, JavaScript, PHP and MySQL.

## Included
- Responsive dark-themed landing page
- About, services, selected-work and contact sections
- Mobile navigation
- PHP contact form with server-side validation
- MySQL inquiry storage using PDO prepared statements

## Requirements
- PHP 8.0+
- MySQL or MariaDB
- Apache (XAMPP, LAMP or similar)
- PHP PDO MySQL extension

## Run on Ubuntu (Apache + PHP + MySQL)

1. Install the required packages:
   ```bash
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysql mysql-server
   ```
2. Copy the `nocturnal_web` folder into Apache's web directory:
   ```bash
   sudo cp -r nocturnal_web /var/www/html/nocturnal
   ```
3. Create the database and table:
   ```bash
   sudo mysql < /var/www/html/nocturnal/database.sql
   ```
4. Open `includes/db.php` and set your MySQL username and password.
   - Default local Ubuntu MySQL root authentication may use socket login. For a simple local project, create a dedicated database user:
   ```sql
   CREATE USER 'nocturnal_user'@'localhost' IDENTIFIED BY 'choose_a_strong_password';
   GRANT SELECT, INSERT ON nocturnal_db.* TO 'nocturnal_user'@'localhost';
   FLUSH PRIVILEGES;
   ```
   Then set `$dbUser = 'nocturnal_user';` and `$dbPass = 'choose_a_strong_password';` in `includes/db.php`.
5. Open `http://localhost/nocturnal/`.

## Run with PHP's development server
From this folder:
```bash
php -S localhost:8000
```
Then open `http://localhost:8000`. PHP's built-in server is for local testing, not production hosting.

## Important customizations
- Replace `hello@nocturnal.dev` in `index.php` with your real business email.
- Update service descriptions and project cards with your real work. The current portfolio cards are clearly labelled concept projects.
- Add your WhatsApp/Instagram links when ready.
- Before public deployment, use HTTPS, configure a non-root database user, keep credentials out of public source control, and add spam protection/rate limiting to the contact form.

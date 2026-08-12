SKILLO.CA - XAMPP SETUP
=======================

1. PROJECT FOLDER
Copy the complete project folder into:
C:\xampp\htdocs\Skillo.ca

2. START XAMPP
Open the XAMPP Control Panel.
Start Apache and MySQL.

3. IMPORT THE DATABASE
Open http://localhost/phpmyadmin/
Click the Import tab.
Choose Database/skillo.sql from this project.
Click Import or Go.

You can import skillo.sql again if needed. It removes the old skillo_ca
database and creates a fresh one, so all old project records will be deleted.

The database name is: skillo_ca
The MySQL username is: root
The MySQL password is empty (the normal XAMPP default).

4. OPEN THE WEBSITE
Go to:
http://localhost/Skillo.ca/

5. SAMPLE PROVIDER LOGIN
Email: daniel@example.com
Password: password1

6. MAIN FILES
index.php - Home page
services.php - Service categories
providers.php - Providers retrieved with SELECT
provider_register.php - Provider form saved with INSERT
provider_login.php - Provider login using a PHP session
provider_dashboard.php - Logged-in provider information
contact.php - Customer request saved with INSERT
admin.php - Providers and requests retrieved with SELECT
Database/skillo.sql - Complete database export

NOTE
The database uses password hashes, and the PHP login pages use password_verify().

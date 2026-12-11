# Setup Guide — Happy Petals

## Before you begin

The supplied source archive contains a PHP application, a MySQL dump, and Composer dependencies. It was not run during this documentation preparation. The steps below describe the expected local XAMPP workflow, but the database mismatch noted below must be resolved before the application can be considered installable.

**Do not deploy the supplied archive as-is.** It contains a credential embedded in source code, payment-slip images, QR images, and a hard-coded admin login. See the security checklist below.

## Requirements

The report lists:
- Windows 10
- PHP
- JavaScript
- HTML5
- CSS
- XAMPP and phpMyAdmin
- Intel Core i3-4005U or equivalent
- 8 GB RAM
- 225 GB SSD

The source also uses MySQL, Composer, and PHPMailer 6.9.3. A current XAMPP installation with compatible PHP and MySQL/MariaDB is a reasonable local development environment, but the exact PHP version used by the original group is not specified.

## 1. Prepare a safe working copy

1. Extract the project archive into a working folder.
2. Do not copy the supplied `payment_slips/` contents into a public repository.
3. Before running email functionality, revoke/rotate the SMTP app password found in the original source archive.
4. Replace hard-coded credentials with local environment configuration before use.
5. Keep payment QR images private until their owner confirms they may be shared.

## 2. Start XAMPP

1. Install XAMPP.
2. Open the XAMPP Control Panel.
3. Start **Apache** and **MySQL**.
4. Place the cleaned project folder under XAMPP's `htdocs` directory.

Example local path:

```text
C:\xampp\htdocs\HappyPetals\
```

The archive's folder is named `mini_shop2`; you may keep that name or rename the folder, but do not change internal filenames or links without checking references.

## 3. Create the database

1. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
2. Create a database named:

```text
mini_shop
```

3. Import `mini_shop.sql` from the project folder.

### Important schema mismatch

The supplied SQL dump defines `products`, `cart`, and `orders`. However, `checkout.php` and admin code refer to additional order fields such as `email`, `payment_method`, and `slip`, which are not included in the supplied `CREATE TABLE orders` definition.

Therefore, importing the supplied SQL file alone is **not sufficient to guarantee that checkout and admin order pages will work**. Compare all SQL queries in the PHP files with the table definitions and create a corrected, tested schema migration before using the application. Do not guess column types or constraints.

## 4. Check database configuration

The supplied `config.php` and `db.php` connect to:
- Host: `localhost`
- Database: `mini_shop`
- Username: `root`
- Password: blank

These are local-development defaults only. Configure a dedicated database user with a strong password for any shared or deployed environment. Keep real credentials outside version control.

## 5. Check Composer dependencies

The supplied `composer.json` requires:

```text
phpmailer/phpmailer: ^6.9
```

The lock file identifies PHPMailer 6.9.3. If Composer is installed and the project has a valid `composer.json`, run this from the project directory:

```bash
composer install
```

The ZIP already contains a `vendor/` directory. Do not commit third-party vendor files unless the group intentionally chooses to do so; dependencies can generally be restored using Composer.

## 6. Open the application

The archive contains `homepage.php` as the Happy Petals customer homepage. With Apache running, try:

```text
http://localhost/HappyPetals/homepage.php
```

If you retain the extracted folder name `mini_shop2`, use:

```text
http://localhost/mini_shop2/homepage.php
```

This URL is inferred from the file layout; it has not been runtime-tested. Some internal links refer to alternate filenames, so navigation may require repair.

## 7. Features to test locally

After resolving the schema mismatch and security issues, test:
- Homepage navigation.
- Product list loading.
- Add-to-cart and cart total calculation.
- Checkout form validation.
- Payment QR display for each payment method.
- Payment-slip upload.
- Admin login and access restrictions.
- Admin order confirmation/cancellation.
- Product insertion and deletion.
- Email notification using newly configured SMTP credentials.

Use test data and test payment images only.

## Security checklist before GitHub publication

- [ ] Revoke/rotate the SMTP app password that was embedded in the source.
- [ ] Remove secrets from all tracked files and Git history.
- [ ] Remove payment slips and customer/transaction information.
- [ ] Confirm QR images are safe to publish.
- [ ] Remove or replace the hard-coded admin credential.
- [ ] Use password hashing and secure session handling.
- [ ] Use prepared SQL statements instead of interpolating user input into SQL.
- [ ] Validate uploaded file type, size, and content; generate safe filenames.
- [ ] Enforce admin authorization on every admin action.
- [ ] Reconcile and test the database schema against every PHP query.
- [ ] Add a `.gitignore` for local configuration, uploads, logs, and vendor files as appropriate.

## Troubleshooting

- **Database connection error:** Check that MySQL is running and that the database name and local credentials match the configuration.
- **Unknown column error:** The supplied SQL dump is missing columns referenced by the PHP code; reconcile the schema.
- **Composer autoload error:** Run `composer install` in the folder containing `composer.json`.
- **Images do not appear:** Check image filenames and relative paths under `images/` and `qr_codes/`.
- **Email does not send:** Configure a new SMTP app password securely and check the PHPMailer SMTP settings.
- **Admin pages are accessible without login:** Review authorization checks; do not expose the current admin area to the internet.

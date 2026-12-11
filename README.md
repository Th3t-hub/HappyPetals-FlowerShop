# Happy Petals — Online Flower Shop Management System

A PHP and MySQL-based online flower shop project developed for **CS(SK)-3156 – Web Development PHP** at the **University of Computer Studies (Pathein)** during the **2025–2026 academic year**.

The application provides a customer-facing flower catalogue and ordering workflow, together with an admin area for product and order management.

## Features found in the source project

### Customer side
- Home, shop, contact, and about pages.
- Product catalogue populated from the MySQL `products` table.
- Add products to a session-based shopping cart.
- View cart quantities and calculated totals.
- Checkout with customer name and email.
- Select KPay, WavePay, or AYA Pay and display the corresponding QR image.
- Upload a payment-slip image with an order.
- Order-completion confirmation page.

### Admin side
- Admin login and dashboard navigation.
- View customer orders and payment-slip details.
- Confirm, cancel, or delete orders.
- Add flower products with a name, price, and image.
- Delete products.
- PHPMailer integration for order-status email notifications.

> The source contains more than one implementation/version of some pages and helper files. The features above are based on the PHP files present in the supplied archive; individual flows should be tested before presenting them as fully working.

## Technology stack

| Technology | Evidence in source |
|---|---|
| PHP | Application pages and server-side logic |
| MySQL | Database connection and SQL schema |
| XAMPP / phpMyAdmin | Reported development environment |
| HTML5 / CSS | Page structure and styling |
| JavaScript | Client-side interactions, including payment QR selection |
| PHPMailer 6.9.3 | Composer dependency for SMTP email |
| Font Awesome 6.5.1 | Icon stylesheet referenced by pages |
| Google Fonts | Fonts loaded by some pages |

The report specifies Windows 10. The source connects to a local MySQL database named `mini_shop`.

## Project structure (simplified)

```text
mini_shop2/
├── homepage.php
├── shopping.php
├── Contect.php
├── about us.php
├── cart.php
├── view_cart.php
├── checkout.php
├── order_complete.php
├── admin_login.php
├── sidebar.php
├── admin.php
├── insert.php
├── config.php
├── db.php
├── mini_shop.sql
├── composer.json
├── images/
├── qr_codes/
└── payment_slips/       # contains uploaded/sample payment images in supplied ZIP
```

The archive also includes additional CSS, JavaScript, PHP files, Composer's `vendor/` directory, and other assets.

## Database

The supplied SQL file is named `mini_shop.sql`. It defines these tables:

- `products`
- `orders`
- `cart`

The PHP source also refers to order fields such as customer email, payment method, and payment-slip path. Those fields are not present in the supplied SQL dump's `CREATE TABLE orders` statement. The database schema therefore needs to be reconciled with the application code before a clean installation can be considered verified.

## Setup

See [`SETUP_GUIDE.md`](SETUP_GUIDE.md) for the XAMPP and database setup outline, plus important security and schema warnings.

## Academic information

- **Institution:** University of Computer Studies (Pathein)
- **Academic year:** 2025–2026
- **Course:** CS(SK)-3156 – Web Development PHP
- **Project:** Online Flower Shop Management System (Happy Petals)
- **Report date:** March 2025
- **Supervisor:** Dr. Gant Gaw Wutt Mhon, Lecturer, Information Technology Supporting and Maintenance

### Group members

- Mg Bhone Thant Nay (Leader) — VCS-85
- Ma Ei Myat Thu — VCS-54
- Ma Ei Sandar Pyae — VCS-55
- Ma Nu Nandar Hlaing — VCS-66
- Ma Hsu Myat Hnin Zan — VCS-70
- Ma Cho Wai Lwin — VCS-74
- Mg Chan Lin Khant — VCS-79
- Ma Thet Htar Moe Myint — VCS-86
- Ma Hsu Myat Wai — VCS-91
- Ma Hnin Su Mon — VCS-99

## Security and publication warning

**Do not publish the supplied ZIP to a public GitHub repository as-is.** Inspection found sensitive material in the archive, including an SMTP app password embedded in PHP source, payment-slip images, and payment QR images. The admin login source also contains a hard-coded credential. These must be addressed before publication:

1. Revoke/rotate the exposed email app password immediately. Remove credentials from source files and use environment variables or an untracked local configuration file.
2. Remove payment-slip uploads and any customer or transaction information from the public repository.
3. Confirm that the QR images are intended for public display before publishing them.
4. Replace the hard-coded admin credential with secure authentication and a hashed password.
5. Review the PHP code for SQL injection, upload validation, and access-control issues before deployment.
6. If the secret has ever been committed to Git history, removing it from the latest files is not enough; clean the repository history before making it public.

## Known issues and verification notes

- The SQL dump and PHP code are not fully aligned: the application references order columns not defined in the supplied SQL dump.
- The archive includes several alternate or overlapping page files. Confirm the intended entry page and route flow.
- Some page links and form handlers appear inconsistent or refer to files not present in the archive.
- The project was inspected from its source archive, but was not executed in a local XAMPP environment during documentation preparation.
- The report describes secure authentication and real-time updates, but the supplied code should be reviewed and tested before those claims are used as production-level capabilities.

## License

No license was specified in the project report. Obtain agreement from the group before adding a license.

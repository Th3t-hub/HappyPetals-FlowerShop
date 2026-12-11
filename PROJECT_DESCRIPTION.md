# Project Description — Happy Petals

## Online Flower Shop Management System

### Overview

Happy Petals is a web-based flower shop management project built with PHP and MySQL. It is intended to let customers browse flower products, add items to a shopping cart, submit an order, select a local payment method, and upload a payment slip. An admin area supports product maintenance and order review.

The project was submitted for CS(SK)-3156 – Web Development PHP at the University of Computer Studies (Pathein), in the 2025–2026 academic year.

## Main objectives in the report

- Allow customers to browse flower arrangements, place orders, and schedule deliveries.
- Automate order processing, inventory management, and customer interactions.
- Provide a payment workflow for online transactions.
- Support use on mobile, tablet, and desktop devices.

The source code demonstrates product browsing, cart and checkout workflows, payment-method QR display, payment-slip upload, and admin order/product functions. Scheduled delivery and responsive behavior should be verified against the actual pages before being claimed as completed features.

## Functional areas found in the source

### Customer interface
- Homepage and navigation.
- Shop page with products loaded from the database.
- Add-to-cart actions and session-based cart records.
- Cart total calculation.
- Checkout form for customer name, email, payment method, and payment-slip image.
- Order completion page.
- About and contact information pages.

### Payment workflow
The checkout page offers KPay, WavePay, and AYA Pay options and contains logic to show a matching QR image. Customers upload an image file as payment evidence. The source stores the uploaded file path with order data.

This is a manual payment-evidence workflow; the inspected source does not establish integration with a payment-provider API or automatic transaction verification.

### Admin interface
- Admin login page.
- Sidebar navigation to the admin home, order confirmation page, and product insertion page.
- Order listing with customer and payment details.
- Confirm, cancel, and delete actions.
- Email notification code using PHPMailer.
- Product insertion and deletion.

## Data model

The supplied `mini_shop.sql` file defines `products`, `cart`, and `orders`. The ER diagram in the report (page 9) also presents these three entities. However, the PHP checkout/admin code references extra order attributes such as email, payment method, and payment slip that are missing from the supplied SQL dump's order-table definition. This discrepancy should be fixed and tested before a fresh setup.

## Technologies

- PHP
- MySQL
- HTML5
- CSS
- JavaScript
- XAMPP / phpMyAdmin
- Composer
- PHPMailer 6.9.3
- Font Awesome 6.5.1

## Interface evidence in the report

- Page 11: Home page and flower shop catalogue.
- Page 12: Contact and About pages.
- Page 13: Shopping cart and checkout form.
- Page 14: Order-completion page and admin login.
- Page 15: Admin home page.
- Page 16: Admin order-confirmation dashboard and product-insertion interface.

## Project status and caveats

This is an academic project archive, not a verified production-ready e-commerce platform. The source contains sensitive credentials and payment-related images, a hard-coded admin login, and database-schema inconsistencies. It also needs a security review for SQL injection, password handling, file uploads, and authorization. Do not deploy it publicly or use real customer payment data until these issues are resolved.

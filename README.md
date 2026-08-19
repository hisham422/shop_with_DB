# Haga Helwa

Haga Helwa is a PHP/MySQL online store with customer pages, authentication, shopping-cart functionality, and an admin area for managing products and categories.

## Requirements

- XAMPP with Apache and MySQL
- PHP with the `mysqli` extension
- A MySQL database named `haga_helwa`

## Installation

1. Place the project inside the XAMPP web root, for example:

   `C:\xampp\htdocs\Rout\Haga_Helwa_DB`

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

3. Create a MySQL database named `haga_helwa` in phpMyAdmin and create/import the tables required by the application, including `users`, `products`, and `categories`.

4. Check the database settings in [inc/conn.php](inc/conn.php). The current configuration expects:

   - Host: `localhost`
   - User: `root`
   - Password: empty
   - Database: `haga_helwa`

5. Open the storefront in a browser:

   `http://localhost/Rout/Haga_Helwa_DB/`

## Main Pages

- `index.php` - Home page
- `shop.php` - Product listing; requires customer login
- `product.php` - Product details
- `cart.php` - Shopping cart
- `login.php` - Customer and admin login
- `signup.php` - Customer registration
- `about.php`, `blog.php`, and `contact.php` - Informational pages

## Admin Area

Users whose database role is `admin` are redirected to the admin dashboard after login:

`http://localhost/Rout/Haga_Helwa_DB/admin/view/layout.php`

The admin area includes product and category management pages. Product images are uploaded under `admin/upload/`.

## Authentication

- New customer passwords must be at least six characters long.
- Customer accounts are created through `signup.php`.
- Admin access depends on the user's `role` value in the `users` table.
- Use `logout.php` to end the current session.

## Project Structure

```text
.
├── admin/       Admin dashboard, views, handlers, and uploads
├── css/         Storefront stylesheets
├── handle/      Customer login and registration handlers
├── img/         Storefront images
├── inc/         Shared header, footer, database, and message files
├── js/          Storefront JavaScript
├── index.php    Storefront home page
├── shop.php     Product listing
└── cart.php     Shopping cart
```

## Notes

This project is intended to run through Apache/PHP in XAMPP. Do not open the PHP files directly from the file system; use the localhost URL so PHP and MySQL can execute correctly.

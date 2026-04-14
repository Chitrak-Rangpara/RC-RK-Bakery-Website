RC & RK Bakery Shop - Dynamic E-commerce Website
==============================================

A full-featured, dynamic e-commerce website for a bakery, built with PHP, MySQL, and modern web technologies. Ideal for beginners learning full-stack web development.

Table of Contents
-----------------
1. Features
2. Tech Stack
3. Project Structure
4. Installation Guide
5. Getting Started
6. Admin Panel Guide
7. Configuration
8. User Features
9. Security Features
10. Troubleshooting
11. Contributing
12. License

1. Features
-----------
Customer Features:
- User Authentication: Mobile/Email-based login with OTP verification
- Product Catalog: Browse products by categories (Breads, Pastries, Cakes, Cookies)
- Shopping Cart: Add/remove items with real-time updates via AJAX
- Order Management: Place orders, track status, view order history
- Responsive Design: Mobile-first, works seamlessly on all devices
- Contact System: Contact form with admin notifications

Admin Features:
- Dashboard: Overview of orders, customers, products, and revenue
- Product Management: Add, edit, delete products with image uploads
- Order Management: View, filter, and update order statuses
- Customer Management: View customer profiles and order history
- Reports: Export customer data to CSV
- Image Management: Upload and manage product images

2. Tech Stack
-------------
- Backend: PHP 8.0+, MySQL 5.7+
- Frontend: HTML5, CSS3 (Tailwind CSS), JavaScript (ES6+)
- Authentication: Session-based with OTP verification
- File Upload: PHP file handling with validation
- Security: PDO prepared statements, input validation, XSS protection

3. Project Structure
--------------------
rc-rk-bakery/
├── admin/                     # Admin panel files
│   ├── index.php             # Admin dashboard
│   ├── products.php          # Product management
│   ├── orders.php            # Order management
│   ├── customers.php         # Customer management
│   ├── order-details.php     # Individual order details
│   ├── customer-details.php  # AJAX customer details
│   └── export-customers.php  # CSV export functionality
├── images/                    # Static product images
│   ├── hero-bg.jpg
│   ├── about-us.jpg
│   └── product-images/
├── uploads/                   # User-uploaded images (dynamically created)
├── config.php                # Database configuration
├── index.php                 # Main homepage
├── login.php                 # User authentication
├── verify.php                # OTP verification
├── dashboard.php             # User dashboard
├── checkout.php              # Order checkout
├── order-success.php         # Order confirmation
├── order-details.php         # Order details page
├── cart_handler.php          # AJAX cart operations
├── contact_handler.php       # Contact form processor
├── newsletter.php            # Newsletter subscription
├── logout.php                # Session logout
├── cancel-order.php          # Order cancellation
├── database.sql              # Database schema
├── .htaccess                 # URL rewriting

4. Installation Guide
---------------------
Prerequisites:
- PHP 8.0+ installed
- MySQL 5.7+ installed
- Web server (Apache recommended)
- Composer (optional, for dependency management)

Steps:
1. Clone or download the repository to your local machine.
2. Copy the project folder to your web server's root directory (e.g., htdocs for Apache).
3. Import the `database.sql` file into your MySQL database to set up the schema.
4. Update `config.php` with your database credentials (host, username, password, database name).
5. Ensure the `uploads/` directory has write permissions (chmod 755 or 777).
6. Access the website via your web server (e.g., http://localhost/rc-rk-bakery).

5. Getting Started
------------------
- For Users: Visit the homepage (`index.php`) to browse products, register/login, or add items to the cart.
- For Admins: Access the admin panel via `admin/index.php` (default credentials: check `database.sql` or configure during setup).
- OTP Verification: Ensure an email or SMS gateway is configured for OTP delivery (modify `verify.php` as needed).

6. Admin Panel Guide
--------------------
- Login to `admin/index.php` using admin credentials.
- Dashboard: View key metrics (orders, revenue, etc.).
- Products: Add/edit/delete products with image uploads.
- Orders: Manage order statuses (Pending, Shipped, Delivered, etc.).
- Customers: View customer details and order history.
- Reports: Export customer data as CSV via `export-customers.php`.

7. Configuration
----------------
- Database: Edit `config.php` to set MySQL credentials:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_USER', 'your_username');
  define('DB_PASS', 'your_password');
  define('DB_NAME', 'bakery_db');
# 🌸 Skincare Store Portal

A full-stack e-commerce web application for a skincare store, built with PHP and MySQL. Users can browse products, manage a cart, place orders, and handle their account — all through a clean, responsive interface.

---

## 📁 Project Structure

```
skincare-website/
├── index.php            # Homepage with hero section and featured products
├── products.php         # Product listing page
├── product_detail.php   # Individual product detail page
├── cart.php             # Shopping cart
├── checkout.php         # Checkout page
├── place_order.php      # Order placement handler
├── process_order.php    # Order processing logic
├── order_success.php    # Order confirmation page
├── thank_you.php        # Thank you page post-order
├── login.php            # User login
├── register.php         # User registration
├── logout.php           # Session logout
├── profile.php          # User profile page
├── about.php            # About page
├── contact.php          # Contact page
├── privacy.php          # Privacy policy
├── terms.php            # Terms and conditions
├── config.php           # Database configuration (PDO)
└── fallback_products.json  # Static product data fallback
```

---

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS (custom styling), JavaScript
- **Backend:** PHP (with sessions)
- **Database:** MySQL via PDO
- **Data Fallback:** JSON (for products when DB is unavailable)

---

## ⚙️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL
- A local server like XAMPP, WAMP, or LAMP

### Steps

1. **Clone or download** this repository into your server's root folder (e.g., `htdocs` for XAMPP).

2. **Create the database:**
   - Open phpMyAdmin (or MySQL CLI)
   - Create a database named `skincare`
   - Import your SQL schema if available

3. **Configure the database** in `config.php`:
   ```php
   $host = 'localhost';
   $db   = 'skincare';
   $user = 'root';
   $pass = '';  // update with your MySQL password
   ```

4. **Start your local server** and navigate to:
   ```
   http://localhost/skincare-website/
   ```

---

## ✨ Features

- 🛍️ Product browsing with detail pages
- 🛒 Add to cart and checkout flow
- 👤 User registration, login, and profile management
- 📦 Order placement and confirmation
- 📄 Static pages: About, Contact, Privacy Policy, Terms
- 🔄 JSON fallback for products if database is unavailable

---

## 🚀 Future Improvements

- Admin dashboard for managing products and orders
- Payment gateway integration
- Product search and filter functionality
- Email notifications for order confirmation

---

## 👩‍💻 Developer

Built independently as part of an MCA academic project.

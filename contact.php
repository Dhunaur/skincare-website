<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Skincare Store</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: linear-gradient(to bottom right, #f6f6f6, #eaeaea);
      color: #333;
    }
    header {
      background: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .logo {
      font-weight: bold;
      font-size: 1.8rem;
      color: #2c2c2c;
    }
    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s;
    }
    nav a:hover {
      color: #f653a6;
    }
    main {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
      padding: 30px;
    }
    h1 {
      color: #f653a6;
      margin-bottom: 20px;
    }
    form label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }
    form input, form textarea {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 5px;
      font-size: 1rem;
    }
    .btn-submit {
      background: #f653a6;
      color: white;
      border: none;
      padding: 12px 25px;
      font-weight: 700;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1rem;
      margin-top: 20px;
      transition: background-color 0.3s ease;
    }
    .btn-submit:hover {
      background: #d73c86;
    }
    footer {
      text-align: center;
      padding: 20px;
      background: #f4bbd3;
      color: white;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
<header>
  <div class="logo">🌸 Skincare Store</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="cart.php">Cart</a>
    <a href="register.php">Register</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="profile.php">Profile</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>
<main>
  <h1>Contact Us</h1>
  <form method="POST" action="contact_submit.php">
    <label>Your Name *</label>
    <input type="text" name="name" required>

    <label>Email Address *</label>
    <input type="email" name="email" required>

    <label>Subject *</label>
    <input type="text" name="subject" required>

    <label>Message *</label>
    <textarea name="message" rows="6" required></textarea>

    <button type="submit" class="btn-submit">Send Message</button>
  </form>
</main>
<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>
</body>
</html>
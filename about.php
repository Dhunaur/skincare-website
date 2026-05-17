<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - Skincare Store</title>
  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

    .about-section {
      padding: 60px 10%;
      background: #fff;
      border-radius: 10px;
      max-width: 1000px;
      margin: 60px auto;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    }

    .about-section h1 {
      color: #f653a6;
      font-size: 2.5rem;
      margin-bottom: 20px;
      text-align: center;
    }

    .about-section p {
      font-size: 1.1rem;
      line-height: 1.8;
      color: #555;
      margin-bottom: 20px;
    }

    footer {
      text-align: center;
      padding: 25px;
      margin-top: 60px;
      background: #f4bbd3;
      color: white;
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .about-section {
        padding: 30px 20px;
      }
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

<section class="about-section">
  <h1>About Us</h1>
  <p>Welcome to Skincare Store — your number one source for all things skincare. We're dedicated to giving you the very best products, focused on quality, customer service, and uniqueness.</p>
  <p>Founded in 2024, our mission is to bring top-quality skincare products that help you feel confident in your skin. We carefully select products with natural ingredients and proven effectiveness.</p>
  <p>We believe that self-care and skincare should be accessible and enjoyable for everyone.</p>
  <p>Thank you for choosing us to be part of your skincare journey.</p>
</section>

<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>

</body>
</html>

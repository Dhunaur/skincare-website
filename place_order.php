<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Place Order - Skincare Store</title>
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
      max-width: 900px;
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
    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    .btn-submit {
      background: #f653a6;
      color: white;
      border: none;
      padding: 14px 25px;
      font-weight: 700;
      border-radius: 30px;
      font-size: 1rem;
      margin-top: 30px;
      cursor: pointer;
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
    <a href="login.php">Login</a>
  </nav>
</header>

<main>
  <h1>Place Your Order</h1>
  <form method="POST" action="process_order.php">
    <label for="full_name">Full Name *</label>
    <input type="text" name="full_name" id="full_name" required>

    <label for="email">Email *</label>
    <input type="email" name="email" id="email" required>

    <label for="address">Address *</label>
    <input type="text" name="address" id="address" required>

    <label for="city">City *</label>
    <input type="text" name="city" id="city" required>

    <label for="zip">ZIP Code *</label>
    <input type="text" name="zip" id="zip" required>

    <label for="payment_method">Payment Method *</label>
    <select name="payment_method" id="payment_method" required>
      <option value="credit_card">Credit Card</option>
      <option value="paypal">PayPal</option>
      <option value="cod">Cash on Delivery</option>
    </select>

    <button type="submit" class="btn-submit">Confirm Order</button>
  </form>
</main>

<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>
</body>
</html>

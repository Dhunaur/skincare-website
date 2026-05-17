<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Terms of Service - Skincare Store</title>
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
      margin: 40px auto 80px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
      padding: 30px;
      line-height: 1.7;
    }
    h1 {
      color: #f653a6;
      margin-bottom: 20px;
    }
    ul {
      padding-left: 20px;
    }
    li {
      margin-bottom: 10px;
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
  <h1>Terms of Service</h1>
  <p>Welcome to Skincare Store. By using this website, you agree to the following terms and conditions:</p>
  <ul>
    <li>All products listed are for skincare purposes only.</li>
    <li>Prices and availability are subject to change without notice.</li>
    <li>We do not guarantee results from using any product.</li>
    <li>Orders are subject to acceptance and availability.</li>
    <li>Personal data collected will be handled according to our privacy policy.</li>
  </ul>
  <p>This agreement is governed by the laws applicable in your region.</p>
</main>
<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>
</body>
</html>

<?php
session_start();
$fallbackProducts = json_decode(file_get_contents('fallback_products.json'), true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home - Skincare Store</title>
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

    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 10%;
      background: #fff;
      border-radius: 0 0 20px 20px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .hero-text {
      max-width: 50%;
    }

    .hero-text h1 {
      font-size: 3rem;
      color: #222;
      margin-bottom: 20px;
    }

    .hero-text p {
      font-size: 1.1rem;
      color: #666;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    .hero-text .buttons {
      display: flex;
      gap: 15px;
    }

    .btn {
      padding: 14px 30px;
      border-radius: 30px;
      border: none;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-shop {
      background: #f653a6;
      color: white;
    }

    .btn-shop:hover {
      background: #d73c86;
    }

    .hero-image img {
      max-width: 480px;
      width: 100%;
      border-radius: 10px;
    }

    .products-section {
      padding: 60px 10%;
      text-align: center;
    }

    .products-section h2 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 40px;
    }

    .products-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .product-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      width: 220px;
      padding: 20px;
      text-align: center;
    }

    .product-card img {
      max-width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .product-card h4 {
      font-size: 1rem;
      margin: 10px 0;
    }

    .product-card p {
      color: #555;
      font-size: 1rem;
      margin-bottom: 15px;
    }

    .add-btn {
      background: #fcebe8;
      color: #222;
      border: none;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      font-size: 20px;
      cursor: pointer;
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
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 40px 20px;
      }
      .hero-text, .hero-image {
        max-width: 100%;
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

<section class="hero">
  <div class="hero-text">
    <p style="text-transform: uppercase; letter-spacing: 1px; color: #999;">Summer offers running</p>
    <h1>Best Beauty Items</h1>
    <p>
      Discover the finest skincare products to rejuvenate and refresh your beauty routine. From creams to cleansers, find your perfect match.
    </p>
    <div class="buttons">
      <a href="products.php" class="btn btn-shop">Start Shopping</a>
    </div>
  </div>
  <div class="hero-image">
    <img src="https://cdn.tirabeauty.com/v2/billowing-snowflake-434234/tira-p/wrkr/products/pictures/item/free/resize-w:1080/1170561/sCATIuzsW-1170561_1.jpg" alt="Beauty Products" />
  </div>
</section>

<section class="products-section">
  <h2>Best Selling Products</h2>
  <div class="products-grid">
    <?php
    $count = 0;
    foreach ($fallbackProducts as $product):
      if ($count >= 4) break;
      $count++;
    ?>
      <div class="product-card">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <h4><?= htmlspecialchars($product['name']) ?></h4>
        <p>$<?= number_format($product['price'], 2) ?></p>
        <form method="post" action="cart.php">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <button class="add-btn" type="submit" name="add_from_home">+</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>

</body>
</html>

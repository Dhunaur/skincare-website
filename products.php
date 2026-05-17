<?php
session_start();
require 'config.php';

// Initialize cart session if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $add_id = (int)$_GET['add'];
    $_SESSION['cart'][$add_id] = ($_SESSION['cart'][$add_id] ?? 0) + 1;
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Products - Skincare Store</title>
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
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px 60px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }
    .product-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.2s;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .product-card img {
      width: 100%;
      height: 260px;
      object-fit: cover;
    }
    .product-content {
      padding: 15px;
      flex-grow: 1;
    }
    .product-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #f653a6;
      margin-bottom: 10px;
    }
    .product-desc {
      font-size: 0.9rem;
      color: #555;
      line-height: 1.4;
      max-height: 50px;
      overflow: hidden;
    }
    .product-footer {
      padding: 15px;
      border-top: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .price {
      font-size: 1.1rem;
      font-weight: bold;
      color: #f653a6;
    }
    .btn-buy, .btn-add-cart {
      background: #f653a6;
      color: #fff;
      padding: 8px 14px;
      font-size: 0.9rem;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .btn-buy:hover, .btn-add-cart:hover {
      background: #d73c86;
    }
    footer {
      text-align: center;
      padding: 20px;
      background: #f4bbd3;
      color: white;
      font-size: 0.9rem;
      margin-top: 40px;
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
    <a href="cart.php">Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
    <a href="register.php">Register</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="profile.php">Profile</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>

<main>
<?php
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fallback if DB is empty
if (!$products) {
    $products = json_decode(file_get_contents("fallback_products.json"), true);
}

foreach ($products as $product): ?>
  <div class="product-card">
    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    <div class="product-content">
      <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
    </div>
    <div class="product-footer">
      <span class="price">$<?= number_format($product['price'], 2) ?></span>
      <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn-buy">View</a>
      <a href="products.php?add=<?= $product['id'] ?>" class="btn-add-cart">Add to Cart</a>
    </div>
  </div>
<?php endforeach; ?>
</main>

<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>
</body>
</html>

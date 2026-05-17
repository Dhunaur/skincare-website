<?php
require 'config.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

// Try fetching from the database
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Fallback to JSON
if (!$product) {
    $fallbackPath = __DIR__ . '/fallback_products.json';
    if (file_exists($fallbackPath)) {
        $jsonData = file_get_contents($fallbackPath);
        $fallbackProducts = json_decode($jsonData, true);

        foreach ($fallbackProducts as $item) {
            if (isset($item['id']) && $item['id'] == $id) {
                $product = $item;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($product['name'] ?? 'Product Not Found') ?> - Skincare Store</title>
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
      font-size: 1.8rem;
      font-weight: bold;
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
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
      padding: 30px;
    }
    .product-container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
    }
    .product-image {
      flex: 1 1 300px;
      max-width: 450px;
    }
    .product-image img {
      width: 100%;
      border-radius: 10px;
      object-fit: contain;
    }
    .product-details {
      flex: 2 1 400px;
    }
    .product-details h1 {
      color: #f653a6;
      font-size: 2.2rem;
      margin-bottom: 15px;
    }
    .product-details p {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    .product-details .price {
      font-size: 1.5rem;
      font-weight: bold;
      color: #f653a6;
      margin-bottom: 25px;
    }
    .btn-cart {
      display: inline-block;
      background: #f653a6;
      color: #fff;
      padding: 12px 25px;
      border: none;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .btn-cart:hover {
      background: #d73c86;
    }
    footer {
      text-align: center;
      padding: 20px;
      background: #f4bbd3;
      color: white;
      font-size: 0.9rem;
      margin-top: 50px;
    }
    @media (max-width: 768px) {
      .product-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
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

<main>
  <?php if ($product): ?>
    <div class="product-container">
      <div class="product-image">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
      </div>
      <div class="product-details">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <div class="price">$<?= number_format($product['price'], 2) ?></div>
        <a class="btn-cart" href="cart.php?add=<?= $product['id'] ?>">Add to Cart</a>
      </div>
    </div>
  <?php else: ?>
    <p>Sorry, product not found.</p>
  <?php endif; ?>
</main>

<footer>
  &copy; <?= date("Y") ?> Skincare Store. All rights reserved.
</footer>
</body>
</html>

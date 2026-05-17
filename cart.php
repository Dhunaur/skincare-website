<?php
session_start();
require 'config.php';

function loadFallbackProducts() {
    $jsonFile = 'fallback_products.json';
    if (!file_exists($jsonFile)) return [];
    $jsonData = file_get_contents($jsonFile);
    $products = json_decode($jsonData, true);
    $fallback = [];
    foreach ($products as $product) {
        if (isset($product['id'])) {
            $fallback[$product['id']] = $product;
        }
    }
    return $fallback;
}

$fallbackProducts = loadFallbackProducts();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_from_home']) && isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];
    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
    header('Location: cart.php');
    exit;
}

if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $add_id = (int)$_GET['add'];
    $_SESSION['cart'][$add_id] = ($_SESSION['cart'][$add_id] ?? 0) + 1;
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    header('Location: checkout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Shopping Cart - Skincare Store</title>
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
    main {
      max-width: 1000px;
      margin: 40px auto 80px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.05);
      padding: 30px;
    }
    h1 {
      color: #f653a6;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 15px;
      text-align: center;
    }
    th {
      background: #f4bbd3;
      color: #fff;
    }
    img.product-img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 6px;
    }
    input[type="number"] {
      width: 60px;
      padding: 5px;
      font-size: 1rem;
      text-align: center;
    }
    .remove-btn {
      background: #f6536d;
      color: #fff;
      border: none;
      padding: 6px 10px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
    }
    .remove-btn:hover {
      background: #d73c47;
    }
    .btn-update {
      background: #f653a6;
      color: #fff;
      border: none;
      padding: 12px 25px;
      font-weight: 700;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1rem;
      margin-right: 10px;
    }
    .btn-update:hover {
      background: #d73c86;
    }
    .btn-checkout {
      background: #4caf50;
      color: #fff;
      border: none;
      padding: 12px 25px;
      font-weight: 700;
      border-radius: 30px;
      cursor: pointer;
      font-size: 1rem;
    }
    .btn-checkout:hover {
      background: #45a048;
    }
    .buttons-container {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
    }
    footer {
      text-align: center;
      padding: 25px;
      margin-top: 60px;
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
  <h1>Your Shopping Cart</h1>
  <?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty. <a href="products.php">Browse products</a>.</p>
  <?php else: ?>
    <form method="POST" action="cart.php">
      <table>
        <thead>
          <tr>
            <th>Product</th>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
            <th>Remove</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $product_id => $qty):
          $product = null;
          try {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
          } catch (Exception $e) {}

          if (!$product && isset($fallbackProducts[$product_id])) {
            $product = $fallbackProducts[$product_id];
          }

          if (!$product) continue;

          $name = htmlspecialchars($product['name']);
          $img = htmlspecialchars($product['image_url']);
          $price = number_format($product['price'], 2);
          $subtotal = $product['price'] * $qty;
          $total += $subtotal;
        ?>
        <tr>
          <td><img class="product-img" src="<?= $img ?>" alt="<?= $name ?>"></td>
          <td><?= $name ?></td>
          <td>$<?= $price ?></td>
          <td><input type="number" name="quantities[<?= $product_id ?>]" value="<?= $qty ?>" min="1"></td>
          <td>$<?= number_format($subtotal, 2) ?></td>
          <td><a class="remove-btn" href="cart.php?remove=<?= $product_id ?>" onclick="return confirm('Remove this product from cart?')">X</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" style="text-align:right; font-weight:bold;">Total:</td>
            <td colspan="2" style="font-weight:bold;">$<?= number_format($total, 2) ?></td>
          </tr>
        </tfoot>
      </table>
      <div class="buttons-container">
        <button type="submit" name="update" class="btn-update">Update Cart</button>
        <button type="submit" name="checkout" class="btn-checkout">Proceed to Checkout</button>
      </div>
    </form>
  <?php endif; ?>
</main>
<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>
</body>
</html>

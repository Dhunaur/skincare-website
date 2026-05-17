<?php
session_start();
require 'config.php';

// Redirect to login if not logged in (for PHP safety)
if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please log in before checking out.');
        window.location.href = 'login.php';
    </script>";
    exit;
}

// Load fallback products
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Checkout - Skincare Store</title>
  <style>
    /* Styling here (use your existing CSS or ask me for full style if missing) */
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
    form label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }
    form input, form select, form textarea {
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
    .order-summary {
      margin-top: 30px;
      padding: 20px;
      background: #f9f9f9;
      border-radius: 8px;
    }
    .order-summary h2 {
      margin-top: 0;
      color: #f653a6;
    }
    .order-summary div {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
    }
    .checkbox-row {
      display: flex;
      align-items: center;
      margin-top: 20px;
      font-size: 0.95rem;
    }
    .checkbox-row input[type="checkbox"] {
      margin-right: 10px;
      transform: scale(1.2);
      cursor: pointer;
    }
    .checkbox-row label {
      color: #000;
    }
    .checkbox-row a {
      color: #007bff;
      text-decoration: none;
    }
    .checkbox-row a:hover {
      text-decoration: underline;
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
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>

<main>
  <h1>Checkout</h1>
  <form method="POST" action="process_order.php">
    <label>Full Name *</label>
    <input type="text" name="full_name" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>Phone Number *</label>
    <input type="text" name="phone" required>

    <label>Address *</label>
    <input type="text" name="address" required>

    <label>City *</label>
    <input type="text" name="city" required>

    <label>State *</label>
    <input type="text" name="state" required>

    <label>ZIP Code *</label>
    <input type="text" name="zip" required>

    <label>Country *</label>
    <input type="text" name="country" required>

    <label>Payment Method *</label>
    <select name="payment_method" required>
      <option value="credit_card">Credit Card</option>
      <option value="paypal">PayPal</option>
      <option value="cod">Cash on Delivery</option>
    </select>

    <div id="credit-card-section" style="display: none; margin-top: 20px;">
      <label>Card Number *</label>
      <input type="text" name="card_number" pattern="\d{16}" maxlength="16" placeholder="1234 5678 9012 3456">
      <label>Expiry Date *</label>
      <input type="text" name="expiry" placeholder="MM/YY" pattern="(0[1-9]|1[0-2])\/\d{2}">
      <label>CVV *</label>
      <input type="text" name="cvv" maxlength="4" pattern="\d{3,4}" placeholder="123">
    </div>

    <div id="paypal-section" style="display: none; margin-top: 20px;">
      <label>PayPal Email *</label>
      <input type="email" name="paypal_email" placeholder="your@email.com">
    </div>

    <label>Order Notes (Optional)</label>
    <textarea name="notes" rows="4" placeholder="Add any special instructions..."></textarea>

    <div class="checkbox-row">
      <input type="checkbox" id="agree_terms" name="agree_terms" required>
      <label for="agree_terms">
        I accept the <a href="terms.php" target="_blank">terms and conditions</a>
      </label>
    </div>

    <div class="order-summary">
      <h2>Order Summary</h2>
      <?php
      $shipping_fee = 10.00;
      $total = 0;

      if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $qty) {
          $product = null;
          try {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
          } catch (Exception $e) {}

          if (!$product && isset($fallbackProducts[$product_id])) {
            $product = $fallbackProducts[$product_id];
          }

          if ($product) {
            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
            echo "<div><span>" . htmlspecialchars($product['name']) . " x $qty</span><span>$" . number_format($subtotal, 2) . "</span></div>";
          }
        }

        $grand_total = $total + $shipping_fee;
        echo "<div><span>Shipping</span><span>$" . number_format($shipping_fee, 2) . "</span></div>";
        echo "<div style='font-weight:bold;'><span>Total</span><span>$" . number_format($grand_total, 2) . "</span></div>";
      } else {
        echo "<div>Your cart is empty.</div>";
      }
      ?>
    </div>

    <button type="submit" class="btn-submit" disabled style="opacity: 0.6; cursor: not-allowed;">Place Order</button>
  </form>
</main>

<footer>© <?= date("Y") ?> Skincare Store. All rights reserved.</footer>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const paymentSelect = document.querySelector("select[name='payment_method']");
    const creditCardSection = document.getElementById("credit-card-section");
    const paypalSection = document.getElementById("paypal-section");

    function togglePaymentFields() {
      const method = paymentSelect.value;
      creditCardSection.style.display = method === "credit_card" ? "block" : "none";
      paypalSection.style.display = method === "paypal" ? "block" : "none";
    }

    paymentSelect.addEventListener("change", togglePaymentFields);
    togglePaymentFields();

    const submitBtn = document.querySelector(".btn-submit");
    const checkbox = document.getElementById("agree_terms");
    checkbox.addEventListener("change", () => {
      submitBtn.disabled = !checkbox.checked;
      submitBtn.style.opacity = checkbox.checked ? '1' : '0.6';
      submitBtn.style.cursor = checkbox.checked ? 'pointer' : 'not-allowed';
    });
  });
</script>
</body>
</html>

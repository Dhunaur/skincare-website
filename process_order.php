<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Skincare Store</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #fafafa;
      color: #333;
    }
    header {
      background: #f4bbd3;
      padding: 20px;
      text-align: center;
      font-size: 2rem;
      color: #fff;
      font-weight: bold;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    nav {
      display: flex;
      justify-content: center;
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    nav a {
      color: #f653a6;
      text-decoration: none;
      padding: 15px 20px;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }
    nav a:hover {
      background: #f4bbd3;
      color: white;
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
    footer {
      text-align: center;
      padding: 20px;
      background: #f4bbd3;
      color: white;
      font-size: 0.9rem;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>
  <header>🌸Skincare Store</header>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="cart.php">Cart</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
  </nav>
  <main>
    <h1>Checkout</h1>
     <h1>Checkout</h1>
    <form method="POST" action="process_order.php">
      <label>Full Name *</label>
      <input type="text" name="full_name" required>

      <label>Email *</label>
      <input type="email" name="email" required>

      <label>Phone *</label>
      <input type="text" name="phone" required>

      <label>Address *</label>
      <input type="text" name="address" required>

      <label>City *</label>
      <input type="text" name="city" required>

      <label>ZIP Code *</label>
      <input type="text" name="zip" required>

      <label>Country *</label>
      <input type="text" name="country" required>

      <label>State *</label>
      <input type="text" name="state" required>

      <label>Order Notes (optional)</label>
      <textarea name="notes" maxlength="255"></textarea>

      <label>Payment Method *</label>
      <select name="payment_method" required>
        <option value="">-- Select --</option>
        <option value="credit_card">Credit Card</option>
        <option value="paypal">PayPal</option>
        <option value="cod">Cash on Delivery</option>
      </select>

      <div class="order-summary">
        <h2>Order Summary</h2>
        <?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Required fields exactly matching your DB columns
    $required = ['full_name', 'email', 'phone', 'address', 'city', 'zip', 'country', 'state', 'payment_method'];

    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            die("Error: Missing required field $field");
        }
    }

    // Sanitize inputs
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));
    $city = htmlspecialchars(trim($_POST['city']));
    $zip = htmlspecialchars(trim($_POST['zip']));
    $country = htmlspecialchars(trim($_POST['country']));
    $state = htmlspecialchars(trim($_POST['state']));
    $payment_method = htmlspecialchars(trim($_POST['payment_method']));
    $notes = !empty($_POST['notes']) ? htmlspecialchars(trim($_POST['notes'])) : null;

    if (!$email) {
        die("Error: Invalid email address.");
    }

    // Calculate total including shipping
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $stmt = $pdo->prepare("SELECT price, name FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            if ($product) {
                $total += $product['price'] * $qty;
            }
        }
    }
    $shipping_fee = 10;
    $total_amount = $total + $shipping_fee;

    // Insert order into DB
    $stmt = $pdo->prepare("INSERT INTO orders (fullname, email, phone, address, city, zip, country, state, notes, payment_method, total_amount, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $success = $stmt->execute([$full_name, $email, $phone, $address, $city, $zip, $country, $state, $notes, $payment_method, $total_amount]);

    if ($success) {
        $order_id = $pdo->lastInsertId();

        // Insert items into order_items
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            if ($product) {
                $product_name = $product['name'];
                $price = $product['price'];
                $subtotal = $price * $qty;

                $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
                $item_stmt->execute([$order_id, $product_id, $product_name, $qty, $price, $subtotal]);
            }
        }

        unset($_SESSION['cart']);
        header("Location: thank_you.php");
        exit;
    } else {
        echo "Error: Could not place order. Please try again.";
    }
} else {
    echo "Invalid request method.";
}
?>
      </div>

      <button type="submit" class="btn-submit">Place Order</button>
    </form>
  </main>
  <footer>© 2024 Skincare Store. All rights reserved.</footer>
</body>
</html>
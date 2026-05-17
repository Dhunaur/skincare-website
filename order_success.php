<?php
session_start();
// Clear cart after successful order
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Order Success - Skincare Store</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: linear-gradient(to bottom right, #f6f6f6, #eaeaea);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      color: #333;
    }

    .popup {
      background: #fff;
      padding: 50px 40px;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 420px;
      width: 100%;
    }

    .popup h2 {
      color: #4caf50;
      font-size: 2.2rem;
      margin-bottom: 15px;
    }

    .popup p {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    .popup a {
      display: inline-block;
      background: #f653a6;
      color: #fff;
      padding: 14px 32px;
      border-radius: 30px;
      font-size: 1rem;
      font-weight: 700;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .popup a:hover {
      background: #d73c86;
    }
  </style>
</head>
<body>
  <div class="popup">
    <h2>Order Placed Successfully!</h2>
    <p>Thank you for shopping with us. Your order has been received and is being processed.</p>
    <a href="index.php">Return to Home</a>
  </div>
</body>
</html>

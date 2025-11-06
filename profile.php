<?php
session_start();

// Redirect to account page if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: account.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - iTechConnectSA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <a href="index.php" class="logo">iTechConnectSA</a>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="products.php">iPhones</a></li>
      <li><a href="macbooks.php">MacBooks</a></li>
      <li><a href="airpods.php">AirPods</a></li>
      <li><a href="watches.php">Watches</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li><a class="active" href="profile.php">Profile</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>

<section class="page">
  <h1>Profile</h1>
  <p><strong>Name:</strong> <?php echo htmlspecialchars($user["name"]); ?></p>
  <p><strong>Email:</strong> <?php echo htmlspecialchars($user["email"]); ?></p>
  <p><a class="btn" href="logout.php">Logout</a></p>
</section>
<!-- Footer -->
<footer>
  <p>&copy; 2025 iTechConnectSA. All Rights Reserved.</p>
  <p>Address: 413 Robert Sobukwe Street, Gauteng, South Africa | Phone: +27 11 123 4567</p>
  
  <div class="social-links">
    <a href="https://www.facebook.com/itechconnectsa" target="_blank">Facebook</a> |
    <a href="https://www.instagram.com/itechconnectsa" target="_blank">Instagram</a> |
    <a href="https://www.twitter.com/itechconnectsa" target="_blank">Twitter</a>
  </div>
</footer>

</body>
</html>

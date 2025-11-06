<?php
session_start();
$message = "";

// Database connection
$host = "localhost";
$user = "root"; // default XAMPP user
$pass = "";     // default XAMPP password is empty
$db   = "iTechConnectSA"; // This is the name of my database

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle signup
if (isset($_POST['signup'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $password);

  if ($stmt->execute()) {
    //  Auto-login after signup
    $_SESSION['logged_in'] = true;
    $_SESSION['user'] = [
      "id" => $conn->insert_id,
      "name" => $name,
      "email" => $email
    ];
    header("Location: account.php"); // redirect back to homepage
    exit;
  } else {
    $message = "⚠️ Error: " . $stmt->error;
  }
  $stmt->close();
}

// Handle login
if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['logged_in'] = true;
      $_SESSION['user'] = [
        "id" => $user['id'],
        "name" => $user['name'],
        "email" => $email
      ];
      header("Location: index.html"); // redirect back to homepage
      exit;
    } else {
      $message = "❌ Invalid password.";
    }
  } else {
    $message = "❌ No account found with that email.";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account - iTechConnectSA</title>
  <link rel="stylesheet" href="css/style.css">
  <script>
    function toggleAccountMenu() {
      const dropdown = document.getElementById("account-dropdown");
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }
  </script>
</head>
<body>
<header>
  <a href="index.html" class="logo">
    <img src="images/logo22.png" alt="iTechConnectSA Logo" style="height:40px;"> iTechConnectSA
  </a>

  <div class="header-right">
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="products.html">iPhones</a></li>
        <li><a href="macbooks.html">MacBooks</a></li>
        <li><a href="airpods.html">AirPods</a></li>
        <li><a href="watches.html">Watches</a></li>
        <li><a href="cart.html">Cart</a></li>
        <li><a class="active" href="account.php">Account</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </nav>

    <!-- Greeting when logged in -->
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
      <span style="margin-right:15px; color:#0f0; font-weight:bold;">
        Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!
      </span>
    <?php endif; ?>

   <!-- 👤 Account Icon with dropdown -->
   <div class="account-icon">
     <img src="images/profile1.png" 
          alt="Account" 
          style="width:22px; height:22px; filter:invert(1); cursor:pointer;"
          onclick="toggleAccountMenu()">

     <div id="account-dropdown" class="account-dropdown" onclick="event.stopPropagation();">
       <?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>

       <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
         <p>Hello, <strong><?php echo $_SESSION['user']['name']; ?></strong>!</p>
         <p><a href="profile.php">Profile</a></p>
         <a href="logout.php">Logout</a>
       <?php else: ?>
         <!-- Login Form -->
         <form method="POST">
           <h4>Log In</h4>
           <input type="email" name="email" placeholder="Email" required>
           <input type="password" name="password" placeholder="Password" required>
           <button type="submit" name="login">Log In</button>
         </form>

         <hr>

         <!-- Signup Form -->
         <form method="POST">
           <h4>Register</h4>
           <input type="text" name="name" placeholder="Full Name" required>
           <input type="email" name="email" placeholder="Email" required>
           <input type="password" name="password" placeholder="Password" required>
           <button type="submit" name="signup">Create Account</button>
         </form>
       <?php endif; ?>
     </div>
   </div>
  </div>
</header>

<section class="page">
  <h1>Welcome to iTechConnectSA</h1>
  <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
    <p>You are logged in as <strong><?php echo $_SESSION['user']['name']; ?></strong>.</p>
  <?php else: ?>
    <p>Please use the profile icon to log in or register.</p>
  <?php endif; ?>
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

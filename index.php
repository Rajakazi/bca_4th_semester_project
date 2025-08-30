<?php
session_start();
include "config.php";

$signup_msg = "";
$login_msg = "";

// ✅ Handle Signup
if(isset($_POST['signup'])){
  $fullname = trim($_POST['fullname']);
  $email    = trim($_POST['email']);
  $username = trim($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // ✅ Step 1: Check duplicate username/email
  $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
  $stmt->bind_param("ss", $username, $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows > 0){
      // Duplicate found
      $signup_msg = "❌ Username or Email already exists!";
  } else {
      // Step 2: Insert new user
      $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("ssss", $fullname, $email, $username, $password);

      if($stmt->execute()){
          $signup_msg = "✅ Signup successful! Please login.";
      } else {
          $signup_msg = "❌ Error: ".$stmt->error;
      }
      $stmt->close();
  }
}


// ✅ Handle Login
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['fullname'];
            header("Location: home.php");
            exit;
        } else {
            $login_msg = "❌ Invalid password.";
        }
    } else {
        $login_msg = "❌ User not found.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Neumorphism Login & Signup</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    /* तिम्रो CSS जस्ताको तस्तै राखियो */
    <?php include "style.css"; ?>
  </style>
</head>
<body>

  <div class="container">
    <div class="logo">
      <img src="img/45b390f095dd40154b9e56bc2ea57279.jpg" alt="Logo">
    </div>
    
    <!-- LOGIN FORM -->
    <div id="loginForm" class="form active">
      <h2>Login</h2>
      <p>Welcome back!</p>
      <form method="POST">
        <div class="input-field">
          <input type="text" name="username" placeholder="Username or Email" required>
          <i class="fa fa-user"></i>
        </div>
        <div class="input-field">
          <input type="password" name="password" placeholder="Password" required>
          <i class="fa fa-lock"></i>
        </div>
        <button class="btn" type="submit" name="login">Login</button>
      </form>
      <p style="color:red;"><?php echo $login_msg; ?></p>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-google"></i></a>
      </div>

      <div class="toggle">
        Forgot password? or <a onclick="toggleForms()">Sign Up</a>
      </div>
    </div>

    <!-- SIGNUP FORM -->
    <div id="signupForm" class="form">
      <h2>Sign Up</h2>
      <p>Create your account</p>
      <form method="POST">
        <div class="input-field">
          <input type="text" name="fullname" placeholder="Full Name" required>
          <i class="fa fa-user"></i>
        </div>
        <div class="input-field">
          <input type="email" name="email" placeholder="Email" required>
          <i class="fa fa-envelope"></i>
        </div>
        <div class="input-field">
          <input type="text" name="username" placeholder="Username" required>
          <i class="fa fa-user"></i>
        </div>
        <div class="input-field">
          <input type="password" name="password" placeholder="Password" required>
          <i class="fa fa-lock"></i>
        </div>
        <button class="btn" type="submit" name="signup">Sign Up</button>
      </form>
      <p style="color:green;"><?php echo $signup_msg; ?></p>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-google"></i></a>
      </div>

      <div class="toggle">
        Already have an account? <a onclick="toggleForms()">Login</a>
      </div>
    </div>
  </div>

  <script>
    function toggleForms() {
      document.getElementById("loginForm").classList.toggle("active");
      document.getElementById("signupForm").classList.toggle("active");
    }
  </script>
</body>
</html>

<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include('connection.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    try {
      
        $query = "SELECT * FROM organizations WHERE email = ?";
        $stmt  = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $message = "User does not exist: " . htmlspecialchars($email);
        } else {
            $row = $result->fetch_assoc();

            if (!password_verify($password, $row['password_hash'])) {
                $message = "Invalid email or password.";
            } else {

                $_SESSION['name']  = $row['org_name'];
                $_SESSION['email'] = $row['email'];

                
                $sql = "SELECT org_id FROM organizations WHERE email = ?";
                $stmt2 = $conn->prepare($sql);
                $stmt2->bind_param("s", $email);
                $stmt2->execute();
                $res2 = $stmt2->get_result();
                if ($res2->num_rows > 0) {
                    $org = $res2->fetch_assoc();
                    $_SESSION['id'] = $org['org_id'];
                }

                header("Location: org-dashboard.php");
                exit;
            }
        }

    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>The Give Circle | Organization Log In</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

</head>
<body>

  <header>
    <div class="logo">
      <div class="logo-circle"></div>
      <div class="logo-text">The Give Circle</div>
    </div>

    <nav class="nav-links">
      <a href="about.html">About</a>
      <a href="about.html">What We Do</a>
      <a href="browse.php">Browse Organisations</a>
      <a href="index.php">Homepage</a>
    </nav>

    <div class="right-tools">
      <div class="search-box">
        <input type="text" placeholder="Enter search term" />
      </div>
      <a href="org-login.php"><button class="btn-donate" >Fundraise</button></a>
    </div>
  </header>

  <main class="auth-page">
    <section class="auth-card">
      <h1>Organization Login</h1>
      <p class="auth-subtext">
        Sign in to create and manage your campaigns.
      </p>

      <form class="auth-form" action="org-login.php" method="post">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="org@email.com" required />

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Enter your password" required />

        <button type="submit" class="auth-primary-btn">Login</button>

        <div class="auth-links">
          <a href="#">Forgot password?</a>
          <span class="dot">|</span>
          <a href="org-signup.php">Create an account</a>
        </div>
      </form>
    </section>
  </main>


  <footer class="site-footer">
  <div class="footer-inner">

    <div class="footer-col">
      <h4>Contact Us</h4>
      <p>The Give Circle</p>
      <p>1 University Avenue, Berekuso</p>
      <p>Accra, PMB CT3 Cantonments</p>
      <p>Email: <a href="mailto:thegivecircle@email.org">thegivecircle@email.org</a></p>
      <p>Phone: +233 53 812 1344</p>
    </div>

  
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="about.html">About Us</a></li>
        <li><a href="browse.php">Ways to Help</a></li>
        <li><a href="org-login.php">Fundraise</a></li>
        <li><a href="#">News & Stories</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Follow Us</h4>
      <div class="social-row">
        <a href="#" class="social-icon"><i class="fa-brands fa-facebook"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="#" class="social-icon"><i class="fa-brands fa-youtube"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    © 2025 The Give Circle. All rights reserved.
  </div>
</footer>

</body>
</html>

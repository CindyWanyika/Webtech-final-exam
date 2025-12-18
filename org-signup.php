<?php
include('connection.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = $_POST['orgName'];
    $email      = $_POST['orgEmail'];
    $contact    = $_POST['contact'];
    $password   = $_POST['password'];
    $password2  = $_POST['confirmPassword'];

    if ($password !== $password2) {
        die("Passwords do not match.");
    }

    
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

    if (!preg_match($pattern, $password)) {
        die("Password must be at least 8 characters long and include uppercase, lowercase, number, and special character.");
    }

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    try {
        $query = "SELECT * FROM organizations WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            die("Organization already exists: " . $email);
        }

        $secure_pass = password_hash($pattern, PASSWORD_BCRYPT);

        $insert = "INSERT INTO organizations (org_name, email, password_hash, contact_phone) VALUES (?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insert);
        $insertStmt->bind_param("ssss", $name, $email, $secure_pass, $contact);
        $insertStmt->execute();

        echo "Organization Added";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>The Give Circle | Organisation Sign Up</title>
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
      <h1>Create Organization Account</h1>
      <p class="auth-subtext">
        Register your organization to launch and manage campaigns.
      </p>

      <form class="auth-form" action="org-signup.php" method="POST">
        <label for="orgName">Organization Name</label>
        <input id="orgName" name="orgName" type="text" placeholder="e.g., Hope Foundation" required />

        <label for="orgEmail">Organization Email</label>
        <input id="orgEmail" name="orgEmail" type="email" placeholder="org@email.com" required />

        <label for="contact">Organization Contact</label>
        <input id="contact" name="contact" type="text" placeholder="e.g. +233 50 123 4567" required />

        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Create a password" required />

        <label for="confirmPassword">Confirm Password</label>
        <input id="confirmPassword" name="confirmPassword" type="password" placeholder="Confirm password" required />

        <button type="submit" class="auth-primary-btn">Create Account</button>

        <div class="auth-links">
          <span>Already have an account?</span>
          <a href="org-login.php">Login</a>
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

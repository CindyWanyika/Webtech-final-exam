<?php
session_start();
include('connection.php');

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$org_id = $_SESSION['id'];
$message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    $update_sql = "UPDATE organizations SET org_name = ?, email = ?, contact_phone = ? WHERE org_id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssi", $name, $email, $phone, $org_id);

    if ($stmt->execute()) {
        $_SESSION['name'] = $name; 
        $_SESSION['email'] = $email;
        $message = "Profile updated successfully.";
        header("Location: org-dashboard.php");
        exit();
    } else {
        $message = "Error updating profile.";
    }
}

$sql = "SELECT org_name, email, contact_phone FROM organizations WHERE org_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
$org = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Give Circle | Edit Profile</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<header>
  <div class="logo">
    <div class="logo-circle"></div>
    <div class="logo-text">The Give Circle</div>
  </div>

  <nav class="nav-links">
    <a href="org-dashboard.php">Dashboard</a>
    <a href="org-profile.php" class="active">Profile</a>
  </nav>

  <div class="right-tools">
    <a href="logout.php" class="btn-outline">Logout</a>
  </div>
</header>

<main class="org-form-page">
  <section class="org-form-card">
    <h1>Edit Organization Profile</h1>

    <?php if ($message): ?>
      <p class="success-message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post">
      <label>Organization Name</label>
      <input type="text" name="name"
        value="<?= htmlspecialchars($org['org_name']) ?>" required />

      <label>Email</label>
      <input type="email" name="email"
        value="<?= htmlspecialchars($org['email']) ?>" required />

      <label>Phone</label>
      <input type="text" name="phone"
        value="<?= htmlspecialchars($org['contact_phone']) ?>"
        placeholder="+233..." />

      <button type="submit" class="btn-primary">Save Changes</button>
    </form>
  </section>
</main>

<footer class="site-footer">
  <div class="footer-bottom">
    © 2025 The Give Circle. All rights reserved.
  </div>
</footer>

</body>
</html>

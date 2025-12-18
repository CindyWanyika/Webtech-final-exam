<?php
session_start();
include('connection.php'); 

// check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}


$email  = $_SESSION['email'];
$name   = $_SESSION['name'];
$org_id = $_SESSION['id'] ;

$sql = "
    SELECT
        c.campaign_id,
        c.title,
        c.description,
        c.image_path,
        c.created_at
    FROM campaigns c
    WHERE c.org_id = ?
    ORDER BY c.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Give Circle | Organization Dashboard</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<div class="page-wrapper">
  <header>
    <div class="logo">
      <div class="logo-circle"></div>
      <div class="logo-text">The Give Circle</div>
    </div>

    <nav class="nav-links">
      <a href="org-dashboard.php">Dashboard</a>
      <a href="org-profile.php">Profile</a>
    </nav>

    <div class="right-tools">
      <a href="logout.php" class="btn-outline">Logout</a>
    </div>
  </header>

  <main class="org-dashboard">

    <aside class="org-sidebar">
      <h3>Organization</h3>
      <ul>
        <li><a href="#" class="active">Campaigns</a></li>
        <li><a href="campaign.php">Add Campaign</a></li>
        <li><a href="org-profile.php">Edit Profile</a></li>
      </ul>
    </aside>

    <section class="org-content">
      <div class="org-content-header">
        <h1><?php echo htmlspecialchars($name); ?> Campaigns</h1>
        <a href="campaign.php" class="btn-primary">+ New Campaign</a>
      </div>

      <div class="org-campaign-list">

        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>

            <div class="org-campaign-card">
              <img src="<?= htmlspecialchars($row['image_path']) ?>" class="campaign-image">
              <h3><?= htmlspecialchars($row['title']) ?></h3>

              <div class="org-card-actions">
                <a href="edit-campaign.php?id=<?= $row['campaign_id'] ?>"
                  class="btn-small">Edit</a>

                <form action="delete-campaign.php" method="post" style="display:inline;">
                  <input type="hidden" name="campaign_id" value="<?= $row['campaign_id'] ?>">
                  <button type="submit" class="btn-small danger">Delete</button>
                </form>
              </div>
            </div>

          <?php endwhile; ?>
        <?php else: ?>

          <p>You have not created any campaigns yet.</p>

        <?php endif; ?>

      </div>

    </section>

  </main>

  <footer class="site-footer">
    <div class="footer-bottom">
      © 2025 The Give Circle. All rights reserved.
    </div>
  </footer>
  </div>
</body>
</html>

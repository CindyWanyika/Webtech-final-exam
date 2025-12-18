<?php
session_start();
require_once "connection.php";

// check if user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $org_id= $_SESSION['id'];
    $title= trim($_POST['title']);
    $description = trim($_POST['description']);
    $category= trim($_POST['category']);
    $location= trim($_POST['location']);
    $needs= $_POST['donation_types'] ?? [];

    if (empty($title) || empty($description) || empty($category) || empty($location)) {
        die("Required fields are missing.");
    }

    $uploadDir = "uploads/campaigns/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $imageTmp = $_FILES['image']['tmp_name'];
    $imageExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (!in_array($imageExt, $allowed)) {
        die("Invalid image type");
    }

    $imageName = uniqid("campaign_") . "." . $imageExt;
    $imagePath = $uploadDir . $imageName;


    if (!move_uploaded_file($imageTmp, $imagePath)) {
        die("Image upload failed");
    }

    $conn->begin_transaction();

    try {
        $sqlCampaign = "
            INSERT INTO campaigns (org_id, title, description, image_path, category, location, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmt = $conn->prepare($sqlCampaign);
        $stmt->bind_param("isssss", $org_id, $title, $description, $imagePath, $category, $location);
        $stmt->execute();

        //Get inserted campaign ID
        $campaign_id = $conn->insert_id;

        if (!empty($needs)) {
            $sqlNeed = "
                INSERT INTO campaignneeds (campaign_id, need_type)
                VALUES (?, ?)
            ";
            $needStmt = $conn->prepare($sqlNeed);

            foreach ($needs as $need) {
                $needStmt->bind_param("is", $campaign_id, $need);
                $needStmt->execute();
            }
        }
        $conn->commit();

        header("Location: org-dashboard.php");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Error creating campaign.". $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Give Circle | Create Campaign</title>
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
    <a href="org-profile.php">Profile</a>
  </nav>

  <div class="right-tools">
    <a href="#" class="btn-outline">Logout</a>
  </div>
</header>

<main class="org-form-page">
  <section class="org-form-card">
    <h1>Create Campaign</h1>

    <form action="campaign.php" method="post" enctype="multipart/form-data">

      <label>Campaign Title</label>
      <input type="text" name="title" placeholder="Campaign title" required />

      <label>Campaign Location</label>
      <input type="text" name="location" placeholder="e.g, Ghana" required />

      <label>Description</label>
      <textarea name="description" placeholder="Describe your campaign" required></textarea>

      <label>Category</label>
      <select name="category" required>
        <option value="Education">Education</option>
        <option value="Health">Health</option>
        <option value="Emergency Relief">Emergency Relief</option>
        <option value="Food Security">Food Security</option>
        <option value="Water and Sanitation">Water and Sanitation</option>
      </select>

      <label>Donation Type Needed</label>
      <div class="checkbox-row">
        <label><input type="checkbox" name="donation_types[]" value="Money"> Money</label>
        <label><input type="checkbox" name="donation_types[]" value="Volunteering"> Volunteering</label>
        <label><input type="checkbox" name="donation_types[]" value="Food"> FoodStuff</label>
        <label><input type="checkbox" name="donation_types[]" value="School"> School Supplies</label>
        <label><input type="checkbox" name="donation_types[]" value="Clothing"> Clothing Items</label>
        <label><input type="checkbox" name="donation_types[]" value="Medical"> Medical Supplies</label>
        <label><input type="checkbox" name="donation_types[]" value="Other"> Other</label>
      </div>

      <label>Select Image:</label>
      <input type="file" name="image" accept="image/*" required>
      
      <button type="submit" class="btn-primary">Save Campaign</button>
    </form>

  </section>
</main>

<footer class="site-footer">
  <div class="footer-bottom">© 2025 The Give Circle. All rights reserved. </div>
</footer>

</body>
</html>

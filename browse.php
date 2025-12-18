<?php
include('connection.php'); 


$sql = "
    SELECT
        c.campaign_id,
        c.title,
        c.description,
        c.image_path,
        c.created_at,
        o.org_name
    FROM campaigns c
    JOIN organizations o ON c.org_id = o.org_id
    ORDER BY c.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>The Give Circle - About</title>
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
      <a href="#">Browse Organisations</a>
      <a href="index.php">Homepage</a>
    </nav>

    <div class="right-tools">
      <div class="search-box">
        <input type="text" placeholder="Enter search term" />
      </div>
      <a href="org-login.php"><button class="btn-donate" >Fundraise</button></a>
    </div>
  </header>

    
  <section class="browse-page">
  <div class="browse-inner">

    <aside class="browse-sidebar">
      <div class="filter-box">
        <h4>Filter by Category</h4>
        <ul class="filter-list">
          <li><button class="filter-item active">All</button></li>
          <li><button class="filter-item">Education</button></li>
          <li><button class="filter-item">Health</button></li>
          <li><button class="filter-item">Emergency Relief</button></li>
          <li><button class="filter-item">Water & Sanitation</button></li>
          <li><button class="filter-item">Food Security</button></li>
        </ul>
      </div>

      <div class="filter-box">
        <h4>Donation Needs</h4>
        <ul class="filter-list">
          <li><button class="filter-item active">All</button></li>
          <li><button class="filter-item">Money</button></li>
          <li><button class="filter-item">Volunteering</button></li>
          <li><button class="filter-item">Foodstuff</button></li>
          <li><button class="filter-item">Clothing</button></li>
          <li><button class="filter-item">Medical Supplies</button></li>
          <li><button class="filter-item">School Supplies</button></li>
        </ul>
      </div>
    </aside>

    <main class="browse-main">
      <div class="browse-toolbar">
        <div class="toolbar-left">
          <label class="sr-only" for="donationType">Donation Type</label>
          <select id="donationType" class="toolbar-select">
            <option value="all">Donation Type: All</option>
            <option value="money">Money</option>
            <option value="volunteering">Volunteering</option>
            <option value="materials">Material Donations</option>
          </select>
        </div>

        <div class="toolbar-right">
          <label class="sr-only" for="orgSearch">Search</label>
          <input
            id="orgSearch"
            class="toolbar-search"
            type="search"
            placeholder="Search organizations or keywords..."
          />
        </div>
      </div>

      <div class="stories-inner">
        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <article class="story-card">
              <div class="story-image">
                  <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
              </div>
              <h3 class="story-title">
                  <?= htmlspecialchars($row['org_name']) ?>: <?= htmlspecialchars($row['title']) ?>
              </h3>
              <a href="campaign-details.php?id=<?= urlencode($row['campaign_id']) ?>" 
              class="story-btn">LEARN MORE</a>
            </article>
          <?php endwhile; ?>
        <?php else: ?>
          <p>No campaigns yet.</p>
        <?php endif; ?>
      </div>
    </main>

  </div>
</section>

  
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
        <li><a href="browse.html">Ways to Help</a></li>
        <li><a href="org-login.html">Fundraise</a></li>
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

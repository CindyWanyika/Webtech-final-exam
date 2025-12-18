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
  <title>The Give Circle</title>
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
      <a href="#">What We Do</a>
      <a href="browse.php">Browse Organisations</a>
      <a href="index.php">Homepage</a>
    </nav>

    <div class="right-tools">
      <div class="search-box">
        <input type="text" placeholder="Enter search term" />
      </div>
      <a href="login.php"><button class="btn-donate" >Fundraise</button></a>
    </div>
  </header>
  <section class="hero">
    <div class="hero-inner">
      <form action="initiate-donation.php" method="post" class="donation-card">

        <h2>Your Gift Today Can Have<br>Double the Impact</h2>

        <input type="hidden" name="campaign_id" value="">
        <input type="hidden" name="donation_scope" value="platform">
        <input type="hidden" name="amount" id="selectedAmount" value="20">
        <input type="hidden" name="email" id="semail" value="kilonzocindy4@gmail.com">

        <div class="freq-toggle">
          <button type="button" class="active">ONE TIME DONATION</button>
        </div>

        <div class="amount-row">
          <button type="button" data-amount="10">$10</button>
          <button type="button" data-amount="15">$15</button>
          <button type="button" data-amount="20" class="selected">$20</button>
          <button type="button" data-amount="50">$50</button>
        </div>

        <p class="donation-info">
          $50 can buy cooking essentials such as a kettle and utensils
          for one displaced family for a month.
        </p>

        <div class="other-amount">
          <span>$</span>
          <input
            type="number"
            min="1"
            placeholder="Enter other amount"
            id="customAmount"
          >
        </div>

        <button type="submit" class="btn-match">
          <span class="btn-match-icon">♥</span>
          DONATE
        </button>

        <div class="payment-logos">
          VISA • MasterCard • PayPal
        </div>

      </form>

    </div>
  </section>
  <section class="impact-banner">
    <div class="impact-inner">
        <h2>The Give Circle connects people to purpose, making it easy to support real needs.</h2>

        <p class="lead">
        The Give Circle helps donors find campaigns and organizations that need support most.
        You can give through <a href="#">cash donations</a>, <a href="#">volunteering</a>, or <a href="#">material support</a>.
        </p>

        <ul>
        <li>
            Browse active campaigns, learn what they need, and choose how you want to help based on
            your budget, time, or available items.
        </li>
        <li>
            For volunteering and material donations, we generate an email template so you can contact
            the organization directly and coordinate quickly.
        </li>
        <li>
            For cash donations, payments are processed securely through third-party payment services to
            support campaigns and organizations.
        </li>
        </ul>

        <p class="closing">
        Organizations can create accounts to launch and manage campaigns, share images, and clearly
        list what support they need so donors can act with confidence.
        </p>
    </div>
    </section>

    <section class="stories-section">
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
    </section>


    <footer class="site-footer">
    <div class="footer-inner">

    <div class="footer-col">
      <h4>Contact Us</h4>
      <p>Give Circle</p>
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
<script>
  const amountButtons = document.querySelectorAll('.amount-row button');
  const amountInput   = document.getElementById('selectedAmount');
  const customInput   = document.getElementById('customAmount');

  amountButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      amountButtons.forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');

      amountInput.value = btn.dataset.amount;
      customInput.value = '';
    });
  });

  customInput.addEventListener('input', () => {
    amountButtons.forEach(b => b.classList.remove('selected'));
    amountInput.value = customInput.value;
  });
</script>

</body>
</html>
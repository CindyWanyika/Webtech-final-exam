<?php
include('connection.php');

if (!isset($_GET['id'])) {
    die("Campaign ID not provided.");
}

$campaign_id = $_GET['id'];

// Prepare statement to prevent SQL injection
$sql = "SELECT c.*, o.org_name, o.email AS org_email
        FROM campaigns c 
        JOIN organizations o ON c.org_id = o.org_id 
        WHERE c.campaign_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $campaign_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Campaign not found.");
}

$campaign = $result->fetch_assoc();


$sqlNeeds = "
    SELECT need_id, need_type
    FROM campaignneeds
    WHERE campaign_id = ?
    AND need_type != 'money'
";

$stmtNeeds = $conn->prepare($sqlNeeds);
$stmtNeeds->bind_param("i", $campaign_id);
$stmtNeeds->execute();
$needsResult = $stmtNeeds->get_result();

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

    
    <section class="details-page" style="background-image: url('<?= htmlspecialchars($campaign['image_path']) ?>');
    background-size: cover;
    background-position: center;">
        <div class="hero-inner">
            <form action="initiate-donation.php" method="post" class="donation-card">

              <h2>Donate to <?php echo htmlspecialchars($campaign['title']) ?> today </h2>

              <input type="hidden" name="campaign_id" value="<?= htmlspecialchars($campaign['campaign_id']) ?>">
              <input type="hidden" name="email" value="<?= htmlspecialchars($campaign['org_email']) ?>">
              <input type="hidden" name="amount" id="selectedAmount" value="250">

              <div class="freq-toggle">
                <button type="button" class="active">ONE TIME DONATION</button>
              </div>

              <div class="amount-row">
                <button type="button" data-amount="150">$10</button>
                <button type="button" data-amount="200">$15</button>
                <button type="button" data-amount="250" class="selected">$20</button>
                <button type="button" data-amount="500">$50</button>
              </div>

              <p class="donation-info">
                $20 today can help <?php echo htmlspecialchars($campaign['org_name']) ?> make a difference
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

    <section 
      class="need-details">
      <div class="details-content">

        <h1 class="campaign-title">
          <?= htmlspecialchars($campaign['title']) ?>
        </h1>

        <p class="org-name">
          By <?= htmlspecialchars($campaign['org_name']) ?>
        </p>

        <p>
          Location: <?= htmlspecialchars($campaign['location']) ?>
        </p>

        <span class="campaign-category">
          <?= htmlspecialchars($campaign['category']) ?>
        </span>
        

        <p class="campaign-description">
          <?= nl2br(htmlspecialchars($campaign['description'])) ?>
        </p>

        <div class="needs-buttons">
          <?php if ($needsResult->num_rows > 0): ?>
            <?php while ($need = $needsResult->fetch_assoc()): ?>

              <?php

                $bodyText ="Hello {$campaign['org_name']},\n\n" .
                "I am interested in supporting your campaign titled \"{$campaign['title']}\".\n\n" .
                "Support type: {$need['need_type']}\n\n" .
                "Please let me know the next steps.\n\n" .
                "Thank you.";

                $mailto ="mailto:" . rawurlencode($campaign['org_email']) .
                "?subject=" . rawurlencode("Interest in {$campaign['title']} ({$need['need_type']})") .
                "&body=" . rawurlencode($bodyText);



              ?>

              <a 
                href="<?= $mailto ?>"
                class="need-btn <?= $need['need_type'] === 'volunteer' ? 'volunteer-btn' : 'item-btn' ?>"
              >
                <?= htmlspecialchars($need['need_type']) ?>
              </a>

            <?php endwhile; ?>
          <?php else: ?>
            <p class="no-needs">This campaign currently has no listed needs.</p>
          <?php endif; ?>
        </div>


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

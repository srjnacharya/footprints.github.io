<?php
$pageTitle = 'Contact & Collaborations | Footprints Through Time';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Footprints Through Time — discover the story of footwear through history, culture, craftsmanship and innovation.">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title><link rel="stylesheet" href="css/style.css"></head>
<body>
<header class="site-header">
 <div class="container nav-wrap">
  <a class="brand" href="index.php" aria-label="Footprints Through Time home">
        <img class="brand-logo" src="img/image.png" alt="Footprints Through Time">
      </a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="nav-links" aria-label="Main navigation">
   <a href="index.php">Home</a><a href="about.php">The Story</a><a href="documentary.php">Episodes</a><a href="presenter.php">Presenter</a><a href="contact.php">Contact</a>
  </nav>
  <a class="nav-cta" href="documentary.php">Explore episodes ↗</a>
 </div>
</header>

<main><section class="page-hero"><div class="container"><div class="eyebrow">Start a conversation</div><h1>Every good story<br><em>begins somewhere.</em></h1><p>For collaborations, research contributions and sponsorship enquiries, get in touch with the Footprints Through Time team.</p></div></section>
<section class="section"><div class="container form-layout">
 <div><div class="section-kicker">Connect with us</div><h2 class="section-heading">Let's create meaningful connections.</h2><p class="section-intro">Have research to share, an idea for a collaboration or an opportunity to support the documentary? Send us a message.</p>
 <div class="contact-details" style="margin-top:28px"><div class="contact-item"><small>Official email</small><a href="mailto:hello@footprintsthroughtime.com">hello@footprintsthroughtime.com</a></div><div class="contact-item"><small>Presented by</small><span>Jannak R. Madaan</span></div><div class="contact-item"><small>YouTube</small><span>Channel link will be added soon</span></div></div>
 </div>
 <div><form class="contact-form" action="contact-submit.php" method="POST">
  <div class="field"><label for="name">Your name</label><input id="name" name="name" required maxlength="100" placeholder="Enter your name"></div>
  <div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" required maxlength="150" placeholder="you@example.com"></div>
  <div class="field"><label for="topic">Enquiry type</label><select id="topic" name="topic" required><option value="">Choose an enquiry type</option><option>Collaboration</option><option>Research contribution</option><option>Sponsorship</option><option>General enquiry</option></select></div>
  <div class="field"><label for="message">Your message</label><textarea id="message" name="message" required maxlength="5000" placeholder="Tell us a little about your enquiry..."></textarea></div>
  <button class="btn btn-filled" type="submit">Send enquiry ↗</button>
  <p class="form-status">Your message will be sent to hello@footprintsthroughtime.com once PHP mail is configured on your hosting server.</p>
 </form></div>
</div></section></main>

<footer class="site-footer"><div class="container">
 <div class="footer-top">
  <div><a class="brand" href="index.php"><span class="brand-mark">⌁</span><span class="brand-name">FOOTPRINTS<br>THROUGH TIME<span>THE STORY OF FOOTWEAR</span></span></a>
   <p class="footer-copy">From the first sandal to the future of footwear. A documentary journey through history, culture, craftsmanship and innovation.</p></div>
  <div class="footer-col"><h4>Explore</h4><a href="about.php">About the documentary</a><a href="documentary.php">Documentary library</a><a href="presenter.php">About the presenter</a><a href="contact.php">Collaborate with us</a></div>
  <div class="footer-col"><h4>Connect</h4><a href="mailto:hello@footprintsthroughtime.com">hello@footprintsthroughtime.com</a><a href="#" class="youtube-placeholder">YouTube channel — link coming soon</a><a href="contact.php">Research & sponsorship enquiries</a></div>
 </div>
 <div class="footer-bottom"><span>© <span id="year"></span> Footprints Through Time. All rights reserved.</span><span>Presented by Jannak R. Madaan</span></div>
</div></footer><script src="js/main.js"></script>
</body></html>
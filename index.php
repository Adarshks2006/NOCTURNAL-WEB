<?php
require_once __DIR__ . '/includes/db.php';
$services = [
 ['01','Website Development','Modern, responsive websites built around your brand and goals.'],
 ['02','E-commerce Solutions','Online stores designed to make browsing and buying simple.'],
 ['03','Web Applications','Custom tools and dashboards that make work easier.'],
 ['04','UI / UX Design','Clear, thoughtful interfaces with detail in every interaction.']
];
$projects = [
 ['NORTHLINE','Brand & business website','Business Website','project-one'],
 ['FORM & FUNCTION','Digital storefront concept','E-commerce','project-two'],
 ['AFTERHOURS','Event experience platform','Web Application','project-three']
];
$sent = isset($_GET['sent']);
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="NOCTURNAL — Web Development · Digital Experiences. Crafted after dark.">
  <title>NOCTURNAL — Web Development & Digital Experiences</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="#home" aria-label="NOCTURNAL home">N<span>.</span></a>
  <button class="menu-toggle" aria-label="Open menu" aria-expanded="false">☰</button>
  <nav class="nav">
    <a href="#about">About</a><a href="#services">Services</a><a href="#work">Selected work</a><a href="#contact" class="nav-cta">Start a project <span>↗</span></a>
  </nav>
</header>

<main>
<section class="hero" id="home">
  <div class="hero-glow"></div>
  <div class="hero-content">
    <p class="eyebrow"><span class="status-dot"></span> INDEPENDENT WEB DEVELOPMENT STUDIO</p>
    <h1>Ideas into<br><span class="outline-text">digital</span> reality<span class="accent">.</span></h1>
    <div class="hero-bottom">
      <p class="hero-copy">Web Development <i>·</i> Digital Experiences<br><strong>Crafted after dark.</strong></p>
      <a href="#work" class="round-link" aria-label="Explore selected work">↓</a>
    </div>
  </div>
  <div class="hero-index"><span>01 / 04</span><span>KERALA, INDIA · AVAILABLE WORLDWIDE</span></div>
</section>

<section class="intro section" id="about">
  <div class="section-label"><span>01</span> / THE STUDIO</div>
  <div class="intro-content">
    <p class="kicker">NOT JUST ANOTHER WEBSITE.</p>
    <h2>We create digital experiences with <span class="muted">purpose, personality and precision.</span></h2>
    <div class="intro-foot"><p>NOCTURNAL is an independent web development brand focused on thoughtful design and reliable development. From a first idea to a finished online presence, every detail has a reason.</p><a class="text-link" href="#contact">GET TO KNOW US <span>↗</span></a></div>
  </div>
</section>

<section class="services section" id="services">
  <div class="section-top"><div class="section-label"><span>02</span> / WHAT WE DO</div><p>DESIGN. DEVELOP. DELIVER.</p></div>
  <h2 class="section-heading">Built for the<br><span class="muted">next move.</span></h2>
  <div class="service-list">
    <?php foreach ($services as $service): ?>
    <article class="service-row"><span class="service-number"><?= htmlspecialchars($service[0]) ?></span><div><h3><?= htmlspecialchars($service[1]) ?></h3><p><?= htmlspecialchars($service[2]) ?></p></div><span class="row-arrow">↗</span></article>
    <?php endforeach; ?>
  </div>
</section>

<section class="work section" id="work">
  <div class="section-top"><div class="section-label"><span>03</span> / SELECTED WORK</div><p>A FEW IDEAS, BROUGHT TO LIFE.</p></div>
  <h2 class="section-heading">Made to<br><span class="muted">make a mark.</span></h2>
  <div class="project-grid">
    <?php foreach ($projects as $i => $project): ?>
    <article class="project-card">
      <a class="project-art <?= htmlspecialchars($project[3]) ?>" href="#contact" aria-label="Discuss a project like <?= htmlspecialchars($project[0]) ?>"><span class="art-index">0<?= $i+1 ?></span><span class="art-word"><?= htmlspecialchars($project[0]) ?></span><span class="art-caption">CONCEPT / NOCTURNAL</span></a>
      <div class="project-meta"><div><h3><?= htmlspecialchars($project[0]) ?></h3><p><?= htmlspecialchars($project[1]) ?></p></div><span><?= htmlspecialchars($project[2]) ?></span></div>
    </article>
    <?php endforeach; ?>
  </div>
  <p class="work-note">Concept projects shown for presentation. Your next project could be here.</p>
</section>

<section class="statement">
  <p>GOOD DIGITAL WORK DOESN'T NEED TO SHOUT.</p>
  <h2>It just needs<br>to <span>work beautifully.</span></h2>
</section>

<section class="contact section" id="contact">
  <div class="section-top"><div class="section-label"><span>04</span> / MAKE IT HAPPEN</div><p>HAVE AN IDEA? LET'S TALK.</p></div>
  <div class="contact-grid">
    <div><h2>Let's build<br>something <span class="muted">meaningful.</span></h2><p class="contact-copy">Tell us what you're thinking. We'll get back to you and take it from there.</p><a class="email-link" href="mailto:hello@nocturnal.dev">hello@nocturnal.dev ↗</a></div>
    <form class="contact-form" action="contact.php" method="POST">
      <label>Your name<input type="text" name="name" placeholder="Name" required maxlength="100"></label>
      <label>Email address<input type="email" name="email" placeholder="you@example.com" required maxlength="190"></label>
      <label>What do you have in mind?<select name="service" required><option value="">Select a service</option><option>Business website</option><option>E-commerce website</option><option>Web application</option><option>UI / UX design</option><option>Something else</option></select></label>
      <label>Project details<textarea name="message" rows="4" placeholder="A little about your project..." required maxlength="5000"></textarea></label>
      <button class="submit-btn" type="submit">SEND INQUIRY <span>↗</span></button>
      <?php if ($sent): ?><p class="form-message success">Thanks! Your message has been received.</p><?php elseif ($error): ?><p class="form-message">Something went wrong. Please try again.</p><?php endif; ?>
    </form>
  </div>
</section>
</main>
<footer class="footer"><a class="footer-brand" href="#home">NOCTURNAL<span>.</span></a><p>Web Development · Digital Experiences<br>Crafted after dark.</p><div><a href="#home">BACK TO TOP ↑</a><span>© <?= date('Y') ?> NOCTURNAL. ALL RIGHTS RESERVED.</span></div></footer>
<script src="assets/js/main.js"></script>
</body>
</html>
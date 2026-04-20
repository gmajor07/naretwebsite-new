<?php
$pageTitle = $pageTitle ?? 'Naret Company Limited';
$pageDescription = $pageDescription ?? 'Naret Company Limited modern website';
$bodyClass = $bodyClass ?? 'index-page';
$activePage = $activePage ?? 'home';
$contact = nw_contact_details();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <meta name="keywords" content="naret, fumigation, miscellaneous port services, container desiccants, tanzania">

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="assets/css/naret-custom.css" rel="stylesheet">
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">
  <header id="header" class="header fixed-top">
    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center">
            <a href="mailto:<?= htmlspecialchars($contact['email']) ?>"><?= htmlspecialchars($contact['email']) ?></a>
          </i>
          <i class="bi bi-phone d-flex align-items-center ms-4">
            <span><?= htmlspecialchars($contact['phone_primary']) ?></span>
          </i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#!" aria-label="Twitter" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#!" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#!" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#!" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="#!" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>

    <div class="branding d-flex align-items-center">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center">
          <div class="naret-brand-text">
            <h1 class="sitename">Naret</h1>
            <span class="naret-brand-subtitle">Company Limited</span>
          </div>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index.php" class="<?= nw_is_active('home', $activePage) ?>">Home</a></li>
            <li><a href="about.php" class="<?= nw_is_active('about', $activePage) ?>">About</a></li>
            <li class="dropdown">
              <a href="#" class="<?= in_array($activePage, ['services', 'fumigation'], true) ? 'active' : '' ?>"><span>Services</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="services.php">Miscellaneous Port</a></li>
                <li><a href="fumigation.php">Fumigation</a></li>
              </ul>
            </li>
            <li><a href="deci.php" class="<?= nw_is_active('deci', $activePage) ?>">Container Desiccants</a></li>
            <li><a href="contact.php" class="<?= nw_is_active('contact', $activePage) ?>">Contact</a></li>
            <li class="naret-admin-link">
              <?php if (isset($_SESSION['admin_id'])): ?>
                <a href="../admin/dashboard.php" title="Admin Dashboard"><i class="fas fa-user-shield"></i></a>
              <?php else: ?>
                <a href="../admin/login.php" title="Admin Login"><i class="fas fa-lock"></i></a>
              <?php endif; ?>
            </li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">

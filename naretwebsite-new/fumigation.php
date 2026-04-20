<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Fumigation Services - Naret Company Limited';
$bodyClass = 'services-page';
$activePage = 'fumigation';

$servicesHeader = getSectionContent('home', 'services_header');
$services = getDetailedServicesFumigation();
$pageDescription = 'Reliable fumigation services from Naret Company Limited.';

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-9">
          <h1 class="heading-title">Fumigation</h1>
          <p class="mb-0"><?= htmlspecialchars($servicesHeader['content'] ?? 'Our company holds a vast experience in providing fumigation in different sectors not less than five years. We are proud of our ability to meet our clients expectations by providing top quality services in a timely manner.') ?></p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Fumigation</li>
      </ol>
    </div>
  </nav>
</div>

<section class="services section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <?php foreach ($services as $index => $service): ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 40) ?>">
          <div class="service-item naret-service-card h-100">
            <div class="service-image">
              <img src="<?= htmlspecialchars(nw_asset($service['image_path'])) ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="img-fluid">
            </div>
            <div class="service-content">
              <?php if (!empty($service['category'])): ?><span class="naret-chip"><?= htmlspecialchars($service['category']) ?></span><?php endif; ?>
              <h3><?= htmlspecialchars($service['title']) ?></h3>
              <p><?= htmlspecialchars($service['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

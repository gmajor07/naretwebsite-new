<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Container Desiccants - Naret Company Limited';
$bodyClass = 'services-page';
$activePage = 'deci';

$servicesContent = [];
if (tableExists('services_content')) {
    $servicesResult = $conn->query('SELECT title, content FROM services_content LIMIT 1');
    $servicesContent = $servicesResult ? ($servicesResult->fetch_assoc() ?? []) : [];
}

$features = [];
if (tableExists('deci')) {
    $featuresResult = $conn->query('SELECT * FROM deci ORDER BY display_order');
    $features = $featuresResult ? $featuresResult->fetch_all(MYSQLI_ASSOC) : [];
}

if (empty($features)) {
    $features = [
        ['image_path' => 'img/logo.png', 'title' => 'Container Desiccants', 'description' => 'Please update your desiccant items from the admin panel to show them here.'],
    ];
}
$pageDescription = nw_excerpt($servicesContent['content'] ?? 'Container desiccant solutions from Naret Company Limited.');

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Container Desiccants</h1>
          <p class="mb-0"><?= htmlspecialchars($servicesContent['content'] ?? 'We provide best in miscellaneous port services.') ?></p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Container Desiccants</li>
      </ol>
    </div>
  </nav>
</div>

<section class="services section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <?php foreach ($features as $index => $feature): ?>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 40) ?>">
          <div class="naret-grid-card h-100">
            <img src="<?= htmlspecialchars(nw_asset(normalizeImagePath($feature['image_path'] ?? '', 'img/logo.png'))) ?>" alt="Container desiccant image <?= $index + 1 ?>" class="img-fluid">
            <?php if (!empty($feature['title']) || !empty($feature['description']) || !empty($feature['content'])): ?>
              <div class="naret-grid-card-body">
                <?php if (!empty($feature['title'])): ?><h3><?= htmlspecialchars($feature['title']) ?></h3><?php endif; ?>
                <?php if (!empty($feature['description'] ?? '')): ?><p><?= htmlspecialchars($feature['description']) ?></p><?php endif; ?>
                <?php if (empty($feature['description'] ?? '') && !empty($feature['content'] ?? '')): ?><p><?= htmlspecialchars($feature['content']) ?></p><?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'About - Naret Company Limited';
$bodyClass = 'about-page';
$activePage = 'about';

$homeContent = getPageContent('home');
$aboutContent = getSectionContent('home', 'about');
$aboutImages = getAllAboutImages();
$aboutPoints = getAboutPoints();
$clients = getClients();
$pageDescription = nw_excerpt($aboutContent['content'] ?? 'Learn more about Naret Company Limited.');

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">About</h1>
          <p class="mb-0"><?= htmlspecialchars($aboutContent['content'] ?? 'Naret Company Limited was established in 2017 to provide the best services in miscellaneous port services, surveyor, fumigation, and general cleanness.') ?></p>
          <p class="deployment-test-note mb-0">Deployment test: this page was updated from Git.</p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">About</li>
      </ol>
    </div>
  </nav>
</div>

<section class="about section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
        <div id="aboutPageCarousel" class="carousel slide naret-rounded-carousel" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach ($aboutImages as $index => $image): ?>
              <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars(nw_asset($image['image_path'])) ?>" class="d-block w-100" alt="About image <?= $index + 1 ?>">
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#aboutPageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#aboutPageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
        <div class="about-content">
          <h2><?= htmlspecialchars($aboutContent['title'] ?? '#1 Top Leading Miscellaneous Port Services') ?></h2>
          <p class="lead"><?= htmlspecialchars($aboutContent['content'] ?? 'Naret Company Limited was established in 2017, under the company (cap 2022) with the objectives of providing the best services in Miscellaneous port services, surveyor, Fumigation, and general cleanness.') ?></p>
          <div class="naret-check-list">
            <?php foreach ($aboutPoints as $point): ?>
              <div class="naret-check-item">
                <?php if (!empty($point['has_icon'])): ?><i class="bi bi-check-circle-fill"></i><?php endif; ?>
                <span><?= nl2br(htmlspecialchars($point['point_text'])) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-4">
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="naret-info-card h-100">
          <div class="naret-card-icon"><i class="fas fa-eye"></i></div>
          <h3>Our Vision</h3>
          <p><?= htmlspecialchars($homeContent['vision_text'] ?? 'To be the leading company that prioritizes customer satisfaction through excellence in port services') ?></p>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <div class="naret-info-card h-100">
          <div class="naret-card-icon"><i class="fas fa-bullseye"></i></div>
          <h3>Our Mission</h3>
          <p><?= htmlspecialchars($homeContent['mission_text'] ?? 'Our goal is to offer customers the best prices, with quality and efficient services in all our operations') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($clients)): ?>
  <section class="section light-background">
    <div class="container section-title" data-aos="fade-up">
      <h2>Trusted By</h2>
      <p>Our clients continue to trust our service, timing, and commitment.</p>
    </div>
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center align-items-center g-4">
        <?php foreach ($clients as $client): ?>
          <div class="col-6 col-md-4 col-lg-2">
            <div class="naret-client-card">
              <img src="<?= htmlspecialchars(nw_asset($client['image_path'])) ?>" alt="Client logo" class="img-fluid">
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

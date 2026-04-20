<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Home - Naret Company Limited';
$bodyClass = 'index-page';
$activePage = 'home';

$homeContent = getPageContent('home');
$headerContent = getHeaderContent('main');
$carouselImages = getCarouselImages();
$homeFeatures = getHomeServiceFeatures();
$aboutContent = getSectionContent('home', 'about');
$aboutImages = getAllAboutImages();
$aboutPoints = getAboutPoints();
$servicesContent = getSectionContent('home', 'services');
$servicesHeader = getSectionContent('home', 'services_header');
$detailedServices = getDetailedServices();
$recentWorks = getRecentWorks();
$clients = getClients();
$ctaContent = getSectionContent('home', 'call_to_action');
$ctaDetails = json_decode($ctaContent['content'] ?? '{}', true) ?: [];
$ctaImages = getAllCtaImages();
$ctaSlides = !empty($ctaImages) ? $ctaImages : [['image_path' => 'img/logo.png']];
$featuredVideo = getFeaturedVideo();
$pageDescription = nw_excerpt($headerContent['paragraph_text'] ?? 'Naret Company Limited provides trusted port services and fumigation solutions.');
$heroPrimaryImage = $carouselImages[0]['image_path'] ?? 'img/logo.png';
$heroSecondaryImage = $carouselImages[1]['image_path'] ?? $heroPrimaryImage;

require_once __DIR__ . '/includes/header.php';
?>

<section id="hero" class="hero section naret-hero">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="hero-content">
          <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
            <div class="badge-item"><i class="bi bi-shield-check"></i><span>Trusted Service</span></div>
            <div class="badge-item"><i class="bi bi-clock"></i><span>Timely Delivery</span></div>
            <div class="badge-item"><i class="bi bi-star-fill"></i><span>Customer Focused</span></div>
          </div>

          <h1 data-aos="fade-right" data-aos-delay="300"><?= $headerContent['heading_text'] ?></h1>

          <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
            <?= htmlspecialchars($headerContent['paragraph_text']) ?>
          </p>

          <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
            <div class="stat-item">
              <h3>5+</h3>
              <p>Years Experience</p>
            </div>
            <div class="stat-item">
              <h3>24/7</h3>
              <p>Client Support</p>
            </div>
            <div class="stat-item">
              <h3>100%</h3>
              <p>Focused Service</p>
            </div>
          </div>

          <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
            <a href="#registerModal" class="btn btn-primary" data-bs-toggle="modal">Get Started</a>
            <?php if ($featuredVideo): ?>
              <a href="https://www.youtube.com/watch?v=<?= urlencode($featuredVideo['youtube_id']) ?>" class="btn btn-outline glightbox">
                <i class="bi bi-play-circle me-2"></i>Watch Featured Video
              </a>
            <?php else: ?>
              <a href="contact.php" class="btn btn-outline">Contact Us</a>
            <?php endif; ?>
          </div>

          <div class="emergency-contact" data-aos="fade-right" data-aos-delay="700">
            <div class="emergency-icon"><i class="bi bi-telephone-fill"></i></div>
            <div class="emergency-info">
              <small>Call us today</small>
              <strong>+255 753 995 084</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
          <div class="main-image">
            <img src="<?= htmlspecialchars(nw_asset($heroPrimaryImage)) ?>" alt="Naret Company Limited service" class="img-fluid">
            <div class="floating-card appointment-card">
              <div class="card-icon">
                <i class="bi bi-calendar-check"></i>
              </div>
              <div class="card-content">
                <h6>Fast Response</h6>
                <p>Service Ready</p>
                <small>Naret Company Limited</small>
              </div>
            </div>
            <div class="floating-card rating-card">
              <div class="card-content">
                <div class="rating-stars">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                </div>
                <h6>Trusted</h6>
                <small>Professional support</small>
              </div>
            </div>
          </div>
          <div class="floating-image-card">
            <img src="<?= htmlspecialchars(nw_asset($heroSecondaryImage)) ?>" alt="Naret service preview" class="img-fluid">
          </div>
          <div class="background-elements">
            <div class="element element-1"></div>
            <div class="element element-2"></div>
            <div class="element element-3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($featuredVideo): ?>
  <section class="section light-background">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Featured Video</h2>
        <p>Watch our latest video presentation</p>
      </div>
      <div class="ratio ratio-16x9 overflow-hidden rounded-4 shadow-lg">
        <iframe
          src="https://www.youtube.com/embed/<?= htmlspecialchars($featuredVideo['youtube_id']) ?>?autoplay=1&mute=1&loop=1&playlist=<?= htmlspecialchars($featuredVideo['youtube_id']) ?>&controls=1&modestbranding=1&rel=0"
          title="Featured video"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen></iframe>
      </div>
    </div>
  </section>
<?php endif; ?>

<section class="section naret-vision-section">
  <div class="container" data-aos="fade-up">
    <div class="section-title">
      <h2>Our Vision &amp; Mission</h2>
      <p>Who we are and what guides our work every day.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="naret-info-card h-100">
          <div class="naret-card-icon"><i class="fas fa-eye"></i></div>
          <h3>Our Vision</h3>
          <p><?= htmlspecialchars($homeContent['vision_text'] ?? 'To be the leading company that prioritizes customer satisfaction through excellence in port services') ?></p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="naret-info-card h-100">
          <div class="naret-card-icon"><i class="fas fa-bullseye"></i></div>
          <h3>Our Mission</h3>
          <p><?= htmlspecialchars($homeContent['mission_text'] ?? 'Our goal is to offer customers the best prices, with quality and efficient services in all our operations') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="services" class="services section">
  <div class="container section-title" data-aos="fade-up">
    <h2><?= htmlspecialchars($servicesContent['title'] ?? 'We Provide Best In Miscellaneous Port Services') ?></h2>
    <p><?= htmlspecialchars($servicesContent['content'] ?? 'We strive to offer our customers the lowest possible price, the best available selection and the most convenience.') ?></p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <?php foreach (array_slice($homeFeatures, 0, 6) as $index => $feature): ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 50) ?>">
          <div class="service-item naret-service-card h-100">
            <div class="service-image">
              <img src="<?= htmlspecialchars(nw_asset($feature['image_path'])) ?>" alt="<?= htmlspecialchars($feature['title']) ?>" class="img-fluid">
            </div>
            <div class="service-content">
              <h3><?= htmlspecialchars($feature['title']) ?></h3>
              <p><?= htmlspecialchars($feature['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="home-about" class="home-about section light-background">
  <div class="container" data-aos="fade-up">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
        <div id="aboutImageCarousel" class="carousel slide naret-rounded-carousel" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach ($aboutImages as $index => $image): ?>
              <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars(nw_asset($image['image_path'])) ?>" class="d-block w-100" alt="About Naret image <?= $index + 1 ?>">
              </div>
            <?php endforeach; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#aboutImageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#aboutImageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
        <div class="about-content">
          <h2 class="section-heading"><?= htmlspecialchars($aboutContent['title'] ?? '#1 Top Leading Miscellaneous Port Services') ?></h2>
          <p class="lead-text"><?= htmlspecialchars($aboutContent['content'] ?? 'NARET COMPANY LIMITED was established in 2017, under the company (cap 2022) with the objectives of providing the best services in Miscellaneous port services, surveyor, Fumigation, and general cleanness.') ?></p>
          <div class="naret-check-list">
            <?php foreach ($aboutPoints as $point): ?>
              <div class="naret-check-item">
                <?php if (!empty($point['has_icon'])): ?><i class="bi bi-check-circle-fill"></i><?php endif; ?>
                <span><?= nl2br(htmlspecialchars($point['point_text'])) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="cta-section mt-4">
            <a href="about.php" class="btn btn-primary">Learn More About Us</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="featured-services section">
  <div class="container section-title" data-aos="fade-up">
    <h2><?= htmlspecialchars($servicesHeader['title'] ?? 'Best Services') ?></h2>
    <p><?= htmlspecialchars($servicesHeader['content'] ?? 'We deal with port services') ?></p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <?php foreach (array_slice($detailedServices, 0, 6) as $index => $service): ?>
        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="<?= 100 + ($index * 50) ?>">
          <div class="naret-grid-card h-100">
            <img src="<?= htmlspecialchars(nw_asset($service['image_path'])) ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="img-fluid">
            <div class="naret-grid-card-body">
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

<section class="section light-background">
  <div class="container" data-aos="fade-up">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div id="ctaImageCarousel" class="carousel slide naret-rounded-carousel" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach ($ctaSlides as $index => $image): ?>
              <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars(nw_asset($image['image_path'])) ?>" class="d-block w-100" alt="Naret CTA image <?= $index + 1 ?>">
              </div>
            <?php endforeach; ?>
          </div>
          <?php if (count($ctaSlides) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#ctaImageCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#ctaImageCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="naret-contact-panel">
          <h2><?= htmlspecialchars($ctaContent['title'] ?? 'Welcome! 20% Off All Our Cleaning Services') ?></h2>
          <div class="contact-info-item">
            <div class="info-icon"><i class="bi bi-telephone"></i></div>
            <div class="info-content">
              <h3>Need Help Call Us</h3>
              <p><?= nl2br(htmlspecialchars($ctaDetails['phone'] ?? '(+255) 753995084' . "\n" . '(+255) 754689775')) ?></p>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="info-icon"><i class="bi bi-envelope"></i></div>
            <div class="info-content">
              <h3>Send Your Mail To Us</h3>
              <p><?= htmlspecialchars($ctaDetails['email'] ?? 'naret@naret.co.tz') ?></p>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
            <div class="info-content">
              <h3>Office Address</h3>
              <p><?= nl2br(htmlspecialchars($ctaDetails['address'] ?? 'Dar es Salaam, Tanzania P.o.Box 6230' . "\n" . 'Kurasini shimo la udongo road opposite of Gates5 stand')) ?></p>
            </div>
          </div>
          <div class="hero-actions mt-4">
            <a href="tel:+255753995084" class="btn btn-primary">Make A Call</a>
            <a href="contact.php" class="btn btn-outline">Get Directions</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Recent Works</h2>
    <p>Portfolio highlights from our services.</p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <?php foreach ($recentWorks as $index => $work): ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 50) ?>">
          <div class="naret-grid-card h-100">
            <img src="<?= htmlspecialchars(nw_asset($work['image_path'])) ?>" alt="<?= htmlspecialchars($work['title']) ?>" class="img-fluid">
            <div class="naret-grid-card-body">
              <h3><?= htmlspecialchars($work['title']) ?></h3>
              <p><?= htmlspecialchars($work['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if (!empty($clients)): ?>
  <section class="section light-background">
    <div class="container section-title" data-aos="fade-up">
      <h2>Our Clients</h2>
      <p>We've built more than working relationships — we've formed true partnerships.</p>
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

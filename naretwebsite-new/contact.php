<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Contact - Naret Company Limited';
$bodyClass = 'contact-page';
$activePage = 'contact';

$ctaContent = getSectionContent('home', 'call_to_action');
$ctaDetails = json_decode($ctaContent['content'] ?? '{}', true) ?: [];
$ctaImages = getAllCtaImages();
$ctaSlides = !empty($ctaImages) ? $ctaImages : [['image_path' => 'img/logo.png']];
$contact = nw_contact_details();
$pageDescription = nw_excerpt($ctaContent['title'] ?? 'Contact Naret Company Limited.');

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-title contact-page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Contact</h1>
          <p class="mb-0">Let’s discuss how Naret can help keep your operations safe, efficient, and professional.</p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Contact</li>
      </ol>
    </div>
  </nav>
</div>

<section class="contact section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="contact-info-wrapper">
          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="100">
            <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
            <div class="info-content">
              <h3>Our Address</h3>
              <p><?= nl2br(htmlspecialchars($ctaDetails['address'] ?? $contact['address'])) ?></p>
            </div>
          </div>

          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="200">
            <div class="info-icon"><i class="bi bi-envelope"></i></div>
            <div class="info-content">
              <h3>Email Address</h3>
              <p><?= htmlspecialchars($ctaDetails['email'] ?? $contact['email']) ?></p>
              <p><?= htmlspecialchars($contact['email']) ?></p>
            </div>
          </div>

          <div class="contact-info-item" data-aos="fade-up" data-aos-delay="300">
            <div class="info-icon"><i class="bi bi-headset"></i></div>
            <div class="info-content">
              <h3>Hours of Operation</h3>
              <p><?= htmlspecialchars($contact['hours']) ?></p>
              <p><?= nl2br(htmlspecialchars($ctaDetails['phone'] ?? $contact['phone_primary'] . "\n" . $contact['phone_secondary'])) ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <?php if (!empty($ctaImages)): ?>
          <div id="contactImageCarousel" class="carousel slide naret-rounded-carousel" data-bs-ride="carousel" data-aos="fade-up" data-aos-delay="200">
            <div class="carousel-inner">
              <?php foreach ($ctaSlides as $index => $image): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                  <img src="<?= htmlspecialchars(nw_asset($image['image_path'])) ?>" class="d-block w-100" alt="Contact image <?= $index + 1 ?>">
                </div>
              <?php endforeach; ?>
            </div>
            <?php if (count($ctaSlides) > 1): ?>
              <button class="carousel-control-prev" type="button" data-bs-target="#contactImageCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#contactImageCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
            <h2>Need Help Call Us</h2>
            <p class="mb-4"><?= nl2br(htmlspecialchars($ctaDetails['phone'] ?? $contact['phone_primary'] . "\n" . $contact['phone_secondary'])) ?></p>
            <a href="tel:+255753995084" class="btn btn-submit">Make A Call</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="container-fluid map-container" data-aos="fade-up" data-aos-delay="200">
    <div class="map-overlay"></div>
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.041888030778!2d39.20657831532762!3d-6.822377295059482!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x185c4f0e5e5e5e5f%3A0x5e5e5e5e5e5e5e5e!2sKurasini%2C%20Dar%20es%20Salaam%2C%20Tanzania!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus"
      width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php $contact = nw_contact_details(); ?>
  </main>

  <footer id="footer" class="footer-16 footer position-relative">
    <div class="container">
      <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-start">
          <div class="col-lg-5">
            <div class="brand-section">
              <a href="index.php" class="logo d-flex align-items-center gap-3 mb-4">
                <img src="<?= htmlspecialchars(nw_asset('img/logo.png')) ?>" alt="Naret logo" class="naret-logo">
                <span class="sitename">NARET</span>
              </a>
              <p class="brand-description">
                Naret Company Limited provides miscellaneous port services, fumigation solutions, and container desiccants with a strong focus on quality, timing, and customer satisfaction.
              </p>

              <div class="contact-info mt-4">
                <div class="contact-item">
                  <i class="bi bi-geo-alt"></i>
                  <span><?= htmlspecialchars($contact['address']) ?></span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-telephone"></i>
                  <span><?= htmlspecialchars($contact['phone_primary']) ?> / <?= htmlspecialchars($contact['phone_secondary']) ?></span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-envelope"></i>
                  <span><?= htmlspecialchars($contact['email']) ?></span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="footer-nav-wrapper">
              <div class="row">
                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Company</h6>
                    <nav class="footer-nav">
                      <a href="index.php">Home</a>
                      <a href="about.php">About Us</a>
                      <a href="contact.php">Contact Us</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Services</h6>
                    <nav class="footer-nav">
                      <a href="services.php">Miscellaneous Port</a>
                      <a href="fumigation.php">Fumigation</a>
                      <a href="deci.php">Desiccants</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Reach Us</h6>
                    <nav class="footer-nav">
                      <a href="tel:+255753995084">Call Now</a>
                      <a href="mailto:<?= htmlspecialchars($contact['email']) ?>">Email Us</a>
                      <a href="contact.php">Location</a>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Actions</h6>
                    <nav class="footer-nav">
                      <a href="#registerModal" data-bs-toggle="modal">Register</a>
                      <a href="#newsletterModal" data-bs-toggle="modal">Newsletter</a>
                      <?php if (isset($_SESSION['admin_id'])): ?>
                        <a href="../admin/dashboard.php">Admin Dashboard</a>
                      <?php else: ?>
                        <a href="../admin/login.php">Admin Login</a>
                      <?php endif; ?>
                    </nav>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="bottom-content" data-aos="fade-up" data-aos-delay="200">
          <div class="row align-items-center">
            <div class="col-lg-6">
              <div class="copyright">
                <p>&copy; <?= date('Y') ?> <span class="sitename">NARET</span>. All rights reserved.</p>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="legal-links">
                <a href="about.php">About</a>
                <a href="services.php">Services</a>
                <a href="contact.php">Contact</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <div id="preloader"></div>

  <div class="modal fade" id="newsletterModal" tabindex="-1" aria-labelledby="newsletterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="newsletterModalLabel">Subscribe to Newsletter</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post">
          <div class="modal-body">
            <p class="mb-3">Enter your email to receive updates from Naret Company Limited.</p>
            <input type="email" name="newsletter_email" class="form-control" placeholder="Email address" required>
          </div>
          <div class="modal-footer">
            <button type="submit" name="subscribe_newsletter" class="btn btn-primary">Subscribe</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registerModalLabel">Register as a Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post">
          <div class="modal-body">
            <div class="mb-3">
              <label for="customerName" class="form-label">Full Name</label>
              <input type="text" name="customer_name" class="form-control" id="customerName" required>
            </div>
            <div class="mb-0">
              <label for="customerPhone" class="form-label">Phone Number</label>
              <input type="tel" name="customer_phone" class="form-control" id="customerPhone" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="register_customer" class="btn btn-primary">Register</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php if (!empty($_SESSION['form_message']) || !empty($_SESSION['form_success'])): ?>
    <div class="naret-flash">
      <div class="alert <?= !empty($_SESSION['form_success']) ? 'alert-success' : 'alert-warning' ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= htmlspecialchars($_SESSION['form_success'] ?? $_SESSION['form_message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
    <?php unset($_SESSION['form_message'], $_SESSION['form_success']); ?>
  <?php endif; ?>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>

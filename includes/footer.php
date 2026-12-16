<?php
/**
 * TEPTENG IT Solutions — Shared Footer
 */
?>
  
  <!-- Footer -->
  <footer class="footer-main">
    <div class="container">
      <div class="row g-4">
        <!-- Brand & About -->
        <div class="col-lg-4 col-md-6">
          <div class="footer-brand">
            <div class="brand-icon">
              <i class="bi bi-hdd-network"></i>
            </div>
            <span>TEPTENG</span>
          </div>
          <p><?= __('footer.about_desc') ?></p>
          <div class="footer-social">
            <a href="<?= e(getSetting('site_facebook', '#')) ?>" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="<?= e(getSetting('site_telegram', '#')) ?>" target="_blank" title="Telegram"><i class="bi bi-telegram"></i></a>
            <a href="https://wa.me/<?= e(getSetting('site_whatsapp', '')) ?>" target="_blank" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            <a href="#" title="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
        
        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6">
          <h5><?= __('footer.quick_links') ?></h5>
          <ul class="footer-links">
            <li><a href="<?= BASE_URL ?>/"><i class="bi bi-chevron-right"></i> <?= __('footer.home') ?></a></li>
            <li><a href="<?= BASE_URL ?>/about.php"><i class="bi bi-chevron-right"></i> <?= __('footer.about') ?></a></li>
            <li><a href="<?= BASE_URL ?>/services.php"><i class="bi bi-chevron-right"></i> <?= __('footer.services') ?></a></li>
            <li><a href="<?= BASE_URL ?>/shop.php"><i class="bi bi-chevron-right"></i> <?= __('footer.shop') ?></a></li>
            <li><a href="<?= BASE_URL ?>/portfolio.php"><i class="bi bi-chevron-right"></i> <?= __('footer.portfolio') ?></a></li>
            <li><a href="<?= BASE_URL ?>/blog.php"><i class="bi bi-chevron-right"></i> <?= __('footer.blog') ?></a></li>
          </ul>
        </div>
        
        <!-- Services -->
        <div class="col-lg-3 col-md-6">
          <h5><?= __('footer.our_services') ?></h5>
          <ul class="footer-links">
            <li><a href="<?= BASE_URL ?>/services.php"><i class="bi bi-chevron-right"></i> <?= __('footer.network') ?></a></li>
            <li><a href="<?= BASE_URL ?>/services.php"><i class="bi bi-chevron-right"></i> <?= __('footer.cctv') ?></a></li>
            <li><a href="<?= BASE_URL ?>/services.php"><i class="bi bi-chevron-right"></i> <?= __('footer.pc_repair') ?></a></li>
            <li><a href="<?= BASE_URL ?>/services.php"><i class="bi bi-chevron-right"></i> <?= __('footer.survey') ?></a></li>
            <li><a href="<?= BASE_URL ?>/contact.php"><i class="bi bi-chevron-right"></i> <?= __('footer.get_quote') ?></a></li>
          </ul>
        </div>
        
        <!-- Contact -->
        <div class="col-lg-3 col-md-6">
          <h5><?= __('footer.contact_us') ?></h5>
          <div class="footer-contact-item">
            <i class="bi bi-geo-alt-fill"></i>
            <span><?= e(getSetting('site_address', 'Krong Bavet, Svay Rieng')) ?></span>
          </div>
          <div class="footer-contact-item">
            <i class="bi bi-telephone-fill"></i>
            <span><?= e(getSetting('site_phone', '+855 12 345 678')) ?></span>
          </div>
          <div class="footer-contact-item">
            <i class="bi bi-envelope-fill"></i>
            <span><?= e(getSetting('site_email', 'info@tepteng-it.com')) ?></span>
          </div>
          <div class="footer-contact-item">
            <i class="bi bi-clock-fill"></i>
            <span><?= __('footer.working_hours') ?></span>
          </div>
        </div>
      </div>
      
      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <p class="mb-0">&copy; <?= date('Y') ?> <a href="<?= BASE_URL ?>/">TEPTENG IT Solutions</a>. <?= __('footer.rights') ?></p>
      </div>
    </div>
  </footer>
  
  <!-- Back to Top Button -->
  <button class="back-to-top" id="backToTop" title="Back to top">
    <i class="bi bi-arrow-up"></i>
  </button>
  
  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Custom JS -->
  <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
  
  <?php if (isset($extraJS)) echo $extraJS; ?>
  
</body>
</html>

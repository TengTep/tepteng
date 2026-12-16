<?php
/**
 * TEPTENG IT Solutions — Contact Page
 */
$currentPage = 'contact';
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with TEPTENG IT Solutions for IT support, network installation quotes, and equipment inquiries. Available via phone, email, and Telegram.';

require_once __DIR__ . '/includes/header.php';

// Check business hours status in Cambodia (UTC+7)
$nowHour = (int)date('G');
$dayOfWeek = (int)date('N'); // 1 = Monday, 7 = Sunday
$isOpen = ($dayOfWeek <= 6 && $nowHour >= 8 && $nowHour < 18);
?>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('contact.page_title') ?? 'Contact Us' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #A7F3D0; font-size: 0.82rem; font-weight: 600;">
      <span class="badge-pulse"></span> Rapid Response • Official Support Channel • Bavet, Svay Rieng
    </div>
    <h1><?= __('contact.subtitle') ?? 'Get In Touch With Our Engineering Team' ?></h1>
    <p class="lead mb-0" style="max-width: 650px; font-size: 1.05rem; color: #CBD5E1;">
      <?= e($pageDescription) ?>
    </p>
  </div>
</section>

<!-- Contact Info Cards -->
<section class="section-padding-sm" style="margin-top:-35px;">
  <div class="container">
    <div class="row g-4">
      
      <!-- Card 1: Location -->
      <div class="col-lg-3 col-md-6">
        <div class="contact-info-card fade-in">
          <div class="contact-icon contact-icon-emerald">
            <i class="bi bi-geo-alt-fill"></i>
          </div>
          <h5><?= __('contact.our_location') ?? 'Our Location' ?></h5>
          <p><?= e(getSetting('site_address', '3593+HRJ, Krong Bavet')) ?></p>
          <span class="contact-badge-chip chip-emerald">
            <i class="bi bi-pin-map-fill"></i> Svay Rieng Hub
          </span>
        </div>
      </div>
      
      <!-- Card 2: Phone -->
      <div class="col-lg-3 col-md-6">
        <div class="contact-info-card fade-in animate-delay-1">
          <div class="contact-icon contact-icon-cyan">
            <i class="bi bi-telephone-fill"></i>
          </div>
          <h5><?= __('contact.call_us') ?? 'Call Us' ?></h5>
          <p>
            <a href="tel:<?= e(getSetting('site_phone', '+85512345678')) ?>" class="fw-bold" style="color:var(--text-dark);">
              <?= e(getSetting('site_phone', '+855 12 369 115')) ?>
            </a>
          </p>
          <span class="contact-badge-chip chip-cyan">
            <i class="bi bi-headset"></i> Direct Line
          </span>
        </div>
      </div>
      
      <!-- Card 3: Email -->
      <div class="col-lg-3 col-md-6">
        <div class="contact-info-card fade-in animate-delay-2">
          <div class="contact-icon contact-icon-amber">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <h5><?= __('contact.email_us') ?? 'Email Us' ?></h5>
          <p>
            <a href="mailto:<?= e(getSetting('site_email', 'info@tepteng-it.com')) ?>" style="color:var(--text-body);">
              <?= e(getSetting('site_email', 'info@tepteng-it.com')) ?>
            </a>
          </p>
          <span class="contact-badge-chip chip-amber">
            <i class="bi bi-shield-check"></i> 24h Response
          </span>
        </div>
      </div>
      
      <!-- Card 4: Telegram -->
      <div class="col-lg-3 col-md-6">
        <div class="contact-info-card fade-in animate-delay-3">
          <div class="contact-icon contact-icon-telegram">
            <i class="bi bi-telegram"></i>
          </div>
          <h5><?= __('contact.telegram') ?? 'Telegram' ?></h5>
          <p>
            <a href="<?= e(getSetting('site_telegram', '#')) ?>" target="_blank" style="color:var(--text-body);">
              <?= __('contact.telegram_msg') ?? 'Message on Telegram' ?>
            </a>
          </p>
          <span class="contact-badge-chip chip-telegram">
            <span class="pulse-dot-online"></span> Online Now
          </span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Contact Form & Sidebar Section -->
<section class="section-padding">
  <div class="container">
    <div class="row g-5">
      
      <!-- Contact Form -->
      <div class="col-lg-7">
        <div class="contact-form fade-in">
          
          <div class="contact-form-header">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h3 class="mb-0 d-flex align-items-center gap-2" style="font-size:1.45rem;font-weight:700;">
                <i class="bi bi-chat-square-dots-fill text-emerald"></i> <?= __('contact.send_message') ?? 'Send Us a Message' ?>
              </h3>
              <span class="badge rounded-pill" style="background:rgba(16,185,129,0.12);color:#059669;font-size:0.75rem;font-weight:700;">
                <i class="bi bi-lightning-charge-fill me-1"></i> Direct Engineering Desk
              </span>
            </div>
            <p class="text-muted mb-0" style="font-size:0.92rem;line-height:1.6;"><?= __('contact.form_desc') ?? 'Fill out the form below and our IT specialist will get back to you within 24 hours.' ?></p>
          </div>
          
          <form id="contactForm" class="needs-validation" novalidate method="POST" action="<?= BASE_URL ?>/api/contact.php">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="contactName" class="form-label"><i class="bi bi-person"></i> <?= __('contact.full_name') ?? 'Full Name' ?> *</label>
                <input type="text" class="form-control" id="contactName" name="name" required placeholder="<?= __('contact.placeholder_name') ?? 'Your Name' ?>">
              </div>
              <div class="col-md-6">
                <label for="contactEmail" class="form-label"><i class="bi bi-envelope"></i> <?= __('contact.email') ?? 'Email Address' ?> *</label>
                <input type="email" class="form-control" id="contactEmail" name="email" required placeholder="<?= __('contact.placeholder_email') ?? 'name@example.com' ?>">
              </div>
              <div class="col-md-6">
                <label for="contactPhone" class="form-label"><i class="bi bi-telephone"></i> <?= __('contact.phone') ?? 'Phone Number' ?></label>
                <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="<?= __('contact.placeholder_phone') ?? '+855 XX XXX XXXX' ?>">
              </div>
              <div class="col-md-6">
                <label for="contactType" class="form-label"><i class="bi bi-tag"></i> <?= __('contact.inquiry_type') ?? 'Inquiry Type' ?> *</label>
                <select class="form-select" id="contactType" name="type" required>
                  <option value=""><?= __('contact.select_inquiry') ?? 'Select inquiry type...' ?></option>
                  <option value="general"><?= __('contact.inq_general') ?? 'General Inquiry' ?></option>
                  <option value="quote"><?= __('contact.inq_quote') ?? 'Network Setup / Equipment Quote' ?></option>
                  <option value="support"><?= __('contact.inq_support') ?? 'Technical Support / Troubleshooting' ?></option>
                </select>
              </div>
              <div class="col-12">
                <label for="contactSubject" class="form-label"><i class="bi bi-card-heading"></i> <?= __('contact.subject') ?? 'Subject' ?> *</label>
                <input type="text" class="form-control" id="contactSubject" name="subject" required placeholder="<?= __('contact.placeholder_subject') ?? 'Brief summary of your inquiry' ?>">
              </div>
              <div class="col-12">
                <label for="contactMessage" class="form-label"><i class="bi bi-chat-left-text"></i> <?= __('contact.message') ?? 'Message' ?> *</label>
                <textarea class="form-control" id="contactMessage" name="message" rows="5" required placeholder="<?= __('contact.placeholder_message') ?? 'Provide details about your project, network environment, or required support...' ?>"></textarea>
              </div>
              <div class="col-12 pt-2">
                <button type="submit" class="btn btn-primary-tepteng w-100 justify-content-center py-3" id="contactSubmitBtn">
                  <i class="bi bi-send-fill"></i> <?= __('btn.send_message') ?? 'Transmit Message' ?>
                </button>
              </div>
            </div>
          </form>
          
          <!-- Success message (hidden by default) -->
          <div id="contactSuccess" class="d-none mt-4">
            <div class="alert alert-success d-flex align-items-center gap-3 p-3 rounded-3" role="alert" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);color:#065F46;">
              <div style="width:46px;height:46px;background:#10B981;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:white;box-shadow:0 0 15px rgba(16,185,129,0.4);">
                <i class="bi bi-check-lg" style="font-size:1.6rem;"></i>
              </div>
              <div>
                <strong style="font-size:1.05rem;color:#047857;">Message Sent Successfully!</strong><br>
                <span style="font-size:0.92rem;color:#065F46;">Thank you for contacting TEPTENG IT Solutions. An engineer will review your request and get back to you within 24 hours.</span>
              </div>
            </div>
          </div>

        </div>
      </div>
      
      <!-- Map & Quick Contact Sidebar -->
      <div class="col-lg-5">
        <div class="slide-right">
          
          <!-- Modern Location Hub Box -->
          <div style="background:linear-gradient(135deg, #0B1120 0%, #0F172A 100%);border-radius:var(--radius-lg);padding:2.25rem 2rem;text-align:center;margin-bottom:1.75rem;border:1px solid rgba(16,185,129,0.3);box-shadow:0 12px 35px rgba(0,0,0,0.15);position:relative;overflow:hidden;">
            <!-- Tech grid watermark decoration -->
            <div style="position:absolute;top:0;right:0;width:150px;height:150px;background:radial-gradient(circle, rgba(16,185,129,0.2) 0%, transparent 70%);filter:blur(25px);pointer-events:none;"></div>
            
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background:rgba(15,23,42,0.8);border:1px solid rgba(16,185,129,0.4);color:#34D399;font-size:0.75rem;font-weight:700;">
              <i class="bi bi-crosshair"></i> 11.082° N, 106.148° E • Bavet, Svay Rieng
            </div>

            <div style="width:68px;height:68px;margin:0 auto 1.25rem;border-radius:50%;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.4);display:flex;align-items:center;justify-content:center;color:#34D399;font-size:2rem;box-shadow:0 0 25px rgba(16,185,129,0.25);">
              <i class="bi bi-geo-alt-fill"></i>
            </div>
            
            <h5 style="color:white;font-weight:700;font-size:1.25rem;margin-bottom:0.5rem;"><?= e(getSetting('site_address', '3593+HRJ, Krong Bavet')) ?></h5>
            <p style="color:#94A3B8;font-size:0.92rem;margin-bottom:1.5rem;"><?= __('contact.visit_office') ?? 'Visit our office or request an on-site engineering survey across Cambodia.' ?></p>
            
            <a href="https://www.google.com/maps/search/<?= urlencode(getSetting('site_address', '3593+HRJ, Krong Bavet')) ?>" target="_blank" class="btn btn-primary-tepteng btn-sm px-4">
              <i class="bi bi-map-fill"></i> <?= __('btn.open_maps') ?? 'Open Google Maps' ?>
            </a>
          </div>
          
          <!-- Quick contact channels -->
          <div style="background:var(--bg-card);border-radius:var(--radius-lg);padding:1.85rem;border:1px solid rgba(226, 232, 240, 0.9);box-shadow:0 4px 18px rgba(0,0,0,0.03);">
            <h5 class="mb-3 d-flex align-items-center gap-2" style="font-weight:700;font-size:1.1rem;">
              <i class="bi bi-lightning-charge-fill" style="color:var(--accent);"></i> <?= __('contact.quick_contact') ?? 'Instant Communication' ?>
            </h5>
            
            <!-- Phone Call -->
            <a href="tel:<?= e(getSetting('site_phone', '+85512345678')) ?>" class="d-flex align-items-center justify-content-between p-3 mb-2 rounded-3 text-decoration-none" style="background:#F8FAFC;border:1px solid rgba(226, 232, 240, 0.8);transition:0.25s;">
              <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#06B6D4,#0D9488);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;box-shadow:0 4px 12px rgba(6,182,212,0.3);">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div>
                  <strong style="color:var(--text-dark);font-size:0.92rem;"><?= __('contact.call_us') ?? 'Direct Hotline' ?></strong>
                  <br><span style="color:#64748B;font-size:0.85rem;"><?= e(getSetting('site_phone', '+855 12 369 115')) ?></span>
                </div>
              </div>
              <span class="badge rounded-pill bg-light text-muted border px-2 py-1" style="font-size:0.75rem;">Voice</span>
            </a>
            
            <!-- Telegram -->
            <a href="<?= e(getSetting('site_telegram', '#')) ?>" target="_blank" class="d-flex align-items-center justify-content-between p-3 mb-2 rounded-3 text-decoration-none" style="background:#F8FAFC;border:1px solid rgba(226, 232, 240, 0.8);transition:0.25s;">
              <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#0088cc,#00a0dc);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;box-shadow:0 4px 12px rgba(0,136,204,0.3);">
                  <i class="bi bi-telegram"></i>
                </div>
                <div>
                  <strong style="color:var(--text-dark);font-size:0.92rem;">Telegram Messenger</strong>
                  <br><span style="color:#64748B;font-size:0.85rem;">Fastest response & file quotes</span>
                </div>
              </div>
              <span class="badge rounded-pill" style="background:rgba(16,185,129,0.12);color:#059669;font-size:0.75rem;font-weight:700;"><span class="pulse-dot-online me-1"></span> Active</span>
            </a>
            
            <!-- WhatsApp -->
            <a href="https://wa.me/<?= e(getSetting('site_whatsapp', '85512345678')) ?>" target="_blank" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none" style="background:#F8FAFC;border:1px solid rgba(226, 232, 240, 0.8);transition:0.25s;">
              <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#25d366,#128c7e);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;box-shadow:0 4px 12px rgba(37,211,102,0.3);">
                  <i class="bi bi-whatsapp"></i>
                </div>
                <div>
                  <strong style="color:var(--text-dark);font-size:0.92rem;">WhatsApp Chat</strong>
                  <br><span style="color:#64748B;font-size:0.85rem;">Business inquiries & support</span>
                </div>
              </div>
              <span class="badge rounded-pill bg-light text-muted border px-2 py-1" style="font-size:0.75rem;">Chat</span>
            </a>
          </div>
          
          <!-- Business hours with Live Open/Closed Status -->
          <div style="background:var(--bg-card);border-radius:var(--radius-lg);padding:1.85rem;border:1px solid rgba(226, 232, 240, 0.9);margin-top:1.5rem;box-shadow:0 4px 18px rgba(0,0,0,0.03);">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="mb-0 d-flex align-items-center gap-2" style="font-weight:700;font-size:1.1rem;">
                <i class="bi bi-clock-fill text-teal"></i> Business Hours
              </h5>
              <?php if ($isOpen): ?>
                <span class="badge rounded-pill" style="background:rgba(16,185,129,0.15);color:#059669;font-size:0.76rem;font-weight:700;">
                  <span class="badge-pulse me-1"></span> Open Now
                </span>
              <?php else: ?>
                <span class="badge rounded-pill bg-secondary-subtle text-secondary" style="font-size:0.76rem;font-weight:700;">
                  <i class="bi bi-moon-stars me-1"></i> Closed Now
                </span>
              <?php endif; ?>
            </div>
            
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:rgba(226,232,240,0.7) !important;">
              <span style="color:#475569;font-size:0.92rem;">Monday - Friday</span>
              <strong style="color:var(--primary);font-size:0.92rem;">8:00 AM - 6:00 PM</strong>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:rgba(226,232,240,0.7) !important;">
              <span style="color:#475569;font-size:0.92rem;">Saturday</span>
              <strong style="color:var(--primary);font-size:0.92rem;">8:00 AM - 4:00 PM</strong>
            </div>
            <div class="d-flex justify-content-between py-2">
              <span style="color:#475569;font-size:0.92rem;">Sunday</span>
              <strong style="color:#94A3B8;font-size:0.92rem;">Closed (Emergency Only)</strong>
            </div>

            <div class="mt-3 p-2.5 rounded-3" style="background:rgba(16,185,129,0.06);border:1px dashed rgba(16,185,129,0.25);">
              <p class="mb-0 text-center" style="font-size:0.82rem;color:#059669;font-weight:600;">
                <i class="bi bi-shield-fill-exclamation me-1"></i> For critical network outages, hotline is available 24/7.
              </p>
            </div>
          </div>

        </div>
      </div>
      
    </div>
  </div>
</section>

<script>
// Contact form AJAX submission
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  
  if (!this.checkValidity()) {
    this.classList.add('was-validated');
    return;
  }
  
  const btn = document.getElementById('contactSubmitBtn');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Transmitting...';
  btn.disabled = true;
  
  const formData = new FormData(this);
  
  fetch(this.action, {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      this.classList.add('d-none');
      document.getElementById('contactSuccess').classList.remove('d-none');
    } else {
      alert(data.message || 'Something went wrong. Please try again.');
      btn.innerHTML = originalText;
      btn.disabled = false;
    }
  })
  .catch(error => {
    alert('Network error. Please try again.');
    btn.innerHTML = originalText;
    btn.disabled = false;
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

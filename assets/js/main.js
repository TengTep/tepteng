/**
 * TEPTENG IT Solutions — Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // ============================================
  // Navbar scroll effect
  // ============================================
  const navbar = document.getElementById('mainNavbar');
  if (navbar) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  }
  
  // ============================================
  // Back to top button
  // ============================================
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 400) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    });
    
    backToTop.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
  
  // ============================================
  // Scroll animations (Intersection Observer)
  // ============================================
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);
  
  document.querySelectorAll('.fade-in, .slide-left, .slide-right, .scale-in').forEach(function(el) {
    observer.observe(el);
  });
  
  // ============================================
  // Counter animation
  // ============================================
  function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-count'));
    const suffix = element.getAttribute('data-suffix') || '';
    const duration = 2000;
    const start = 0;
    const startTime = performance.now();
    
    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      
      // Ease out cubic
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.floor(eased * target);
      
      element.textContent = current.toLocaleString() + suffix;
      
      if (progress < 1) {
        requestAnimationFrame(update);
      }
    }
    
    requestAnimationFrame(update);
  }
  
  // Trigger counters when visible
  const counterObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        const counters = entry.target.querySelectorAll('[data-count]');
        counters.forEach(function(counter) {
          animateCounter(counter);
        });
        counterObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });
  
  document.querySelectorAll('.stats-section, .hero-stats').forEach(function(section) {
    counterObserver.observe(section);
  });
  
  // ============================================
  // Smooth scroll for anchor links
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        const offset = navbar ? navbar.offsetHeight : 0;
        const top = target.getBoundingClientRect().top + window.scrollY - offset - 20;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });
  
  // ============================================
  // Hero particles generation
  // ============================================
  const particlesContainer = document.querySelector('.hero-particles');
  if (particlesContainer) {
    particlesContainer.innerHTML = ''; // clear any old particles
    const canvas = document.createElement('canvas');
    canvas.id = 'networkCanvas';
    canvas.style.position = 'absolute';
    canvas.style.top = '0';
    canvas.style.left = '0';
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    particlesContainer.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let width, height;

    function resize() {
      width = particlesContainer.clientWidth;
      height = particlesContainer.clientHeight;
      canvas.width = width;
      canvas.height = height;
    }
    window.addEventListener('resize', resize);
    resize();

    const nodes = [];
    const numNodes = Math.floor((width * height) / 15000); // Responsive density

    for (let i = 0; i < numNodes; i++) {
      nodes.push({
        x: Math.random() * width,
        y: Math.random() * height,
        vx: (Math.random() - 0.5) * 0.8,
        vy: (Math.random() - 0.5) * 0.8,
        radius: Math.random() * 2 + 1
      });
    }

    let mouse = { x: null, y: null };
    particlesContainer.addEventListener('mousemove', (e) => {
      const rect = particlesContainer.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
    });
    particlesContainer.addEventListener('mouseleave', () => {
      mouse.x = null;
      mouse.y = null;
    });

    function animate() {
      requestAnimationFrame(animate);
      ctx.clearRect(0, 0, width, height);

      for (let i = 0; i < nodes.length; i++) {
        let p = nodes[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(52, 211, 153, 0.75)';
        ctx.fill();

        for (let j = i + 1; j < nodes.length; j++) {
          let p2 = nodes[j];
          let dist = Math.hypot(p.x - p2.x, p.y - p2.y);
          if (dist < 120) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p2.x, p2.y);
            ctx.strokeStyle = `rgba(45, 212, 191, ${0.85 * (1 - dist / 120)})`;
            ctx.lineWidth = 0.65;
            ctx.stroke();
          }
        }

        if (mouse.x !== null) {
          let mDist = Math.hypot(p.x - mouse.x, p.y - mouse.y);
          if (mDist < 150) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(mouse.x, mouse.y);
            ctx.strokeStyle = `rgba(6, 182, 212, ${0.9 * (1 - mDist / 150)})`;
            ctx.lineWidth = 1.3;
            ctx.stroke();
          }
        }
      }
    }
    animate();
  }
  
  // ============================================
  // Close mobile nav on link click
  // ============================================
  const navbarCollapse = document.getElementById('navbarMain');
  if (navbarCollapse) {
    const navLinks = navbarCollapse.querySelectorAll('.nav-link');
    navLinks.forEach(function(link) {
      link.addEventListener('click', function() {
        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
        if (bsCollapse) {
          bsCollapse.hide();
        }
      });
    });
  }
  
  // ============================================
  // Auto-dismiss alerts
  // ============================================
  document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
    setTimeout(function() {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });
  
  // ============================================
  // Form validation styling
  // ============================================
  document.querySelectorAll('form.needs-validation').forEach(function(form) {
    form.addEventListener('submit', function(e) {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  });
  
  // ============================================
  // AJAX Cart Functionality
  // ============================================
  
  function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
      badge.textContent = count;
      if (count > 0) {
        badge.style.display = 'block';
        // Small bounce animation
        badge.classList.add('animate__animated', 'animate__bounceIn');
        setTimeout(() => badge.classList.remove('animate__animated', 'animate__bounceIn'), 1000);
      } else {
        badge.style.display = 'none';
      }
    }
  }

  function showToast(message, type = 'success') {
    const toastHtml = `
      <div class="toast align-items-center text-bg-${type} border-0 position-fixed top-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1060;" id="cartToast">
        <div class="d-flex">
          <div class="toast-body">
            ${type === 'success' ? '<i class="bi bi-check-circle me-2"></i>' : '<i class="bi bi-exclamation-circle me-2"></i>'}
            ${message}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    `;
    const existing = document.getElementById('cartToast');
    if (existing) existing.remove();
    document.body.insertAdjacentHTML('beforeend', toastHtml);
    const toastEl = document.getElementById('cartToast');
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
  }

  // Add to cart buttons
  document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const productId = this.getAttribute('data-id');
      const qtyInput = document.getElementById('qty');
      const qty = qtyInput ? qtyInput.value : 1;
      
      const originalText = this.innerHTML;
      this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
      this.disabled = true;

      const formData = new FormData();
      formData.append('action', 'add');
      formData.append('product_id', productId);
      formData.append('qty', qty);

      fetch('api/cart.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          updateCartBadge(data.count);
          showToast(data.message, 'success');
        } else {
          showToast(data.message, 'danger');
        }
      })
      .catch(err => {
        showToast('Error connecting to server', 'danger');
      })
      .finally(() => {
        this.innerHTML = originalText;
        this.disabled = false;
      });
    });
  });

  // Cart page: update qty
  document.querySelectorAll('.cart-qty-input').forEach(input => {
    input.addEventListener('change', function() {
      const productId = this.getAttribute('data-id');
      const qty = this.value;
      
      const formData = new FormData();
      formData.append('action', 'update');
      formData.append('product_id', productId);
      formData.append('qty', qty);

      fetch('api/cart.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          updateCartBadge(data.count);
          document.getElementById('cartSubtotal').textContent = data.subtotal_formatted;
          document.getElementById('cartTotal').textContent = data.subtotal_formatted;
          this.closest('tr').querySelector('.item-total').textContent = data.item_total_formatted;
        } else {
          showToast(data.message, 'danger');
          this.value = data.qty || 1; // reset to max available if exceeded
        }
      });
    });
  });

  // Cart page: remove item
  document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', function() {
      const productId = this.getAttribute('data-id');
      
      const formData = new FormData();
      formData.append('action', 'remove');
      formData.append('product_id', productId);

      fetch('api/cart.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          this.closest('tr').remove();
          updateCartBadge(data.count);
          
          if (data.count === 0) {
            location.reload(); // Reload to show empty cart message
          } else {
            document.getElementById('cartSubtotal').textContent = data.subtotal_formatted;
            document.getElementById('cartTotal').textContent = data.subtotal_formatted;
          }
        }
      });
    });
  });

  // Cart page: clear cart
  const clearCartBtn = document.getElementById('clearCartBtn');
  if (clearCartBtn) {
    clearCartBtn.addEventListener('click', function() {
      if(confirm('Are you sure you want to empty your cart?')) {
        const formData = new FormData();
        formData.append('action', 'clear');
        
        fetch('api/cart.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
          if (data.success) location.reload();
        });
      }
    });
  }
  
});

/**
 * TEPTENG IT Solutions — Admin Dashboard JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // Sidebar toggle for mobile
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
      sidebar.classList.toggle('show');
      overlay?.classList.toggle('show');
    });
    
    overlay?.addEventListener('click', function() {
      sidebar.classList.remove('show');
      overlay.classList.remove('show');
    });
  }
  
  // Auto-dismiss alerts
  document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
    setTimeout(function() {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      bsAlert.close();
    }, 5000);
  });
  
  // Confirm delete actions
  document.querySelectorAll('[data-confirm]').forEach(function(el) {
    el.addEventListener('click', function(e) {
      const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });
  
  // Image upload preview
  document.querySelectorAll('.image-upload-input').forEach(function(input) {
    input.addEventListener('change', function() {
      const preview = this.closest('.image-upload-wrapper')?.querySelector('.image-preview');
      if (preview && this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  });
  
  // Status change confirmation
  document.querySelectorAll('.status-select').forEach(function(select) {
    const original = select.value;
    select.addEventListener('change', function() {
      if (!confirm('Change status to "' + this.options[this.selectedIndex].text + '"?')) {
        this.value = original;
      }
    });
  });
  
});

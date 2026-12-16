<?php
/**
 * TEPTENG Admin — Dashboard Home
 */
$adminPage = 'dashboard';
$adminPageTitle = 'Dashboard';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

// Fetch dashboard stats
try {
    $totalProducts = dbQueryOne("SELECT COUNT(*) as c FROM products WHERE status = 'active'")['c'] ?? 0;
    $unreadMessages = dbQueryOne("SELECT COUNT(*) as c FROM contact_messages WHERE is_read = 0")['c'] ?? 0;
    $pendingTickets = dbQueryOne("SELECT COUNT(*) as c FROM service_requests WHERE status IN ('open','in_progress')")['c'] ?? 0;
    $totalPosts = dbQueryOne("SELECT COUNT(*) as c FROM blog_posts WHERE status = 'published'")['c'] ?? 0;
    
    $recentMessages = dbQuery("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
    $recentTickets = dbQuery("SELECT sr.*, s.name as service_name FROM service_requests sr LEFT JOIN services s ON sr.service_id = s.id ORDER BY sr.created_at DESC LIMIT 5");
    $lowStockProducts = dbQuery("SELECT p.*, b.name as brand_name FROM products p LEFT JOIN brands b ON p.brand_id = b.id WHERE p.stock_qty <= p.low_stock_threshold AND p.status = 'active' ORDER BY p.stock_qty ASC LIMIT 5");
    
    // Real chart data: revenue for past 7 days
    $weekRevenue = dbQuery("
        SELECT DATE(created_at) as day, COALESCE(SUM(total),0) as revenue
        FROM orders WHERE status NOT IN ('cancelled')
        AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY DATE(created_at)
    ");
    $revenueByDay = [];
    for ($i = 6; $i >= 0; $i--) {
        $revenueByDay[date('Y-m-d', strtotime("-{$i} days"))] = 0;
    }
    foreach ($weekRevenue as $row) {
        $revenueByDay[$row['day']] = (float)$row['revenue'];
    }
    $chartLabels = array_map(fn($d) => date('D', strtotime($d)), array_keys($revenueByDay));
    $chartData   = array_values($revenueByDay);
    
    // Real chart data: product count per category
    $catData = dbQuery("
        SELECT c.name, COUNT(p.id) as cnt
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id AND p.status = 'active'
        GROUP BY c.id, c.name
        ORDER BY cnt DESC
        LIMIT 6
    ");
    $catLabels = array_column($catData, 'name');
    $catCounts = array_map('intval', array_column($catData, 'cnt'));
    
} catch (Exception $e) {
    $totalProducts = $unreadMessages = $pendingTickets = $totalPosts = 0;
    $recentMessages = $recentTickets = $lowStockProducts = [];
    $chartLabels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
    $chartData = [0,0,0,0,0,0,0];
    $catLabels = []; $catCounts = [];
}

$extraAdminJS = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Dashboard Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-dashboard">
      <i class="bi bi-speedometer2"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Enterprise Dashboard
        <span class="badge bg-success" style="font-size:0.75rem;"><i class="bi bi-broadcast"></i> System Live</span>
      </h2>
      <p class="admin-hero-subtitle">Real-time telemetry, store metrics, and IT infrastructure status</p>
    </div>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="<?= BASE_URL ?>/admin/product-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> Add Product
    </a>
    <a href="<?= BASE_URL ?>/admin/messages.php" class="btn btn-outline-secondary" style="border-radius:12px;font-weight:700;font-size:0.88rem;padding:9px 16px;">
      <i class="bi bi-envelope"></i> Messages
    </a>
  </div>
</div>

<!-- KPI Cards -->
<div class="row g-4 mb-4">
  <div class="col-lg-3 col-md-6">
    <div class="kpi-card">
      <div class="kpi-icon icon-theme-products">
        <i class="bi bi-box-seam"></i>
      </div>
      <div class="kpi-value"><?= number_format($totalProducts) ?></div>
      <div class="kpi-label">Active Products</div>
      <div class="kpi-change positive"><i class="bi bi-arrow-up-short"></i> In Catalog</div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="kpi-card">
      <div class="kpi-icon icon-theme-orders">
        <i class="bi bi-envelope"></i>
      </div>
      <div class="kpi-value"><?= number_format($unreadMessages) ?></div>
      <div class="kpi-label">Unread Messages</div>
      <div class="kpi-change positive"><i class="bi bi-chat-dots"></i> Inbox</div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="kpi-card">
      <div class="kpi-icon icon-theme-tickets">
        <i class="bi bi-ticket-detailed"></i>
      </div>
      <div class="kpi-value"><?= number_format($pendingTickets) ?></div>
      <div class="kpi-label">Open Tickets</div>
      <div class="kpi-change <?= $pendingTickets > 0 ? 'negative' : 'positive' ?>">
        <i class="bi <?= $pendingTickets > 0 ? 'bi-exclamation-circle' : 'bi-shield-check' ?>"></i> 
        <?= $pendingTickets > 0 ? 'Requires Action' : 'All Clear' ?>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6">
    <div class="kpi-card">
      <div class="kpi-icon icon-theme-services">
        <i class="bi bi-newspaper"></i>
      </div>
      <div class="kpi-value"><?= number_format($totalPosts) ?></div>
      <div class="kpi-label">Published Posts</div>
      <div class="kpi-change positive"><i class="bi bi-check2-circle"></i> Blog</div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-graph-up"></i> Sales Overview</h5>
      </div>
      <div class="admin-card-body with-padding">
        <div class="chart-container">
          <canvas id="salesChart"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-pie-chart"></i> Products by Category</h5>
      </div>
      <div class="admin-card-body with-padding">
        <div class="chart-container" style="height:250px;">
          <canvas id="categoryChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <!-- Low Stock Alerts -->
  <div class="col-lg-4">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-exclamation-triangle text-warning"></i> Low Stock Alert</h5>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($lowStockProducts)): ?>
        <table class="admin-table">
          <tbody>
            <?php foreach ($lowStockProducts as $lsp): ?>
            <tr>
              <td>
                <strong style="font-size:0.85rem;"><?= e(truncate($lsp['name'], 25)) ?></strong>
                <br><small class="text-muted"><?= e($lsp['brand_name'] ?? '') ?></small>
              </td>
              <td class="text-end"><?= stockBadge($lsp['stock_qty'], $lsp['low_stock_threshold']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
        <div class="admin-empty-state" style="padding:2rem;">
          <i class="bi bi-check-circle" style="font-size:2rem;color:#10B981;"></i>
          <p class="mt-2 mb-0" style="color:var(--text-muted);font-size:0.9rem;">All products are well stocked!</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <!-- Recent Messages -->
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-envelope"></i> Recent Messages</h5>
        <a href="<?= BASE_URL ?>/admin/messages.php" class="btn btn-admin-sm btn-admin-primary">View All</a>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($recentMessages)): ?>
        <table class="admin-table">
          <thead>
            <tr>
              <th>From</th>
              <th>Subject</th>
              <th>Type</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentMessages as $msg): ?>
            <tr>
              <td><strong><?= e($msg['name']) ?></strong></td>
              <td>
                <a href="<?= BASE_URL ?>/admin/message-detail.php?id=<?= $msg['id'] ?>" class="text-decoration-none">
                  <?= e(truncate($msg['subject'], 35)) ?>
                </a>
              </td>
              <td><span class="badge bg-light text-dark border"><?= ucfirst($msg['type']) ?></span></td>
              <td>
                <span class="badge <?= $msg['is_read'] ? 'bg-secondary' : 'bg-success' ?>">
                  <?= $msg['is_read'] ? 'Read' : 'New' ?>
                </span>
              </td>
              <td style="font-size:0.85rem;color:var(--text-muted);"><?= date('M d', strtotime($msg['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
        <div class="admin-empty-state">
          <i class="bi bi-envelope-open"></i>
          <p>No messages yet.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Recent Tickets -->
<div class="row g-4">
  <div class="col-12">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-ticket-detailed"></i> Recent Service Tickets</h5>
        <a href="<?= BASE_URL ?>/admin/tickets.php" class="btn btn-admin-sm btn-admin-primary">View All</a>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($recentTickets)): ?>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Ticket #</th>
              <th>Customer</th>
              <th>Subject</th>
              <th>Priority</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentTickets as $ticket): ?>
            <tr>
              <td><span class="code-chip"><?= e($ticket['ticket_number']) ?></span></td>
              <td><strong><?= e($ticket['customer_name']) ?></strong></td>
              <td><?= e(truncate($ticket['subject'], 40)) ?></td>
              <td><?= priorityBadge($ticket['priority']) ?></td>
              <td><?= ticketStatusBadge($ticket['status']) ?></td>
              <td style="font-size:0.85rem;color:var(--text-muted);"><?= timeAgo($ticket['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php else: ?>
        <div class="admin-empty-state">
          <i class="bi bi-ticket"></i>
          <p>No service tickets yet.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Sales Chart — real weekly revenue
  const salesCtx = document.getElementById('salesChart');
  if (salesCtx) {
    new Chart(salesCtx, {
      type: 'line',
      data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
          label: 'Revenue ($)',
          data: <?= json_encode($chartData) ?>,
          borderColor: '#2E8B57',
          backgroundColor: 'rgba(46,139,87,0.08)',
          borderWidth: 2.5,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#2E8B57',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(0,0,0,0.04)' },
            ticks: { font: { size: 11 }, color: '#9CA3AF' }
          },
          x: {
            grid: { display: false },
            ticks: { font: { size: 11 }, color: '#9CA3AF' }
          }
        }
      }
    });
  }
  
  // Category Chart — real product counts per category
  const catCtx = document.getElementById('categoryChart');
  if (catCtx) {
    const catLabels = <?= json_encode($catLabels) ?>;
    const catCounts = <?= json_encode($catCounts) ?>;
    if (catLabels.length > 0) {
      new Chart(catCtx, {
        type: 'doughnut',
        data: {
          labels: catLabels,
          datasets: [{
            data: catCounts,
            backgroundColor: ['#2E8B57', '#0D9488', '#14B8A6', '#A8E6CF', '#F4A261', '#FACC15'],
            borderWidth: 0,
            hoverOffset: 4,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: { font: { size: 11 }, padding: 12, usePointStyle: true, pointStyle: 'circle' }
            }
          },
          cutout: '65%',
        }
      });
    } else {
      catCtx.closest('.chart-container').innerHTML = '<p class="text-center text-muted mt-4" style="font-size:0.9rem;">No categories yet.</p>';
    }
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

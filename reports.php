<?php
$pageTitle = 'Reports';
$page      = 'reports';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();

// Summary stats
$totalCustomers  = (int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$activeCustomers = (int) $pdo->query("SELECT COUNT(*) FROM customers WHERE status='active'")->fetchColumn();
$inactiveCustomers=(int) $pdo->query("SELECT COUNT(*) FROM customers WHERE status='inactive'")->fetchColumn();
$leadsCount      = (int) $pdo->query("SELECT COUNT(*) FROM customers WHERE status='lead'")->fetchColumn();
$totalLogs       = (int) $pdo->query('SELECT COUNT(*) FROM interaction_logs')->fetchColumn();

// Interactions by type
$byType = $pdo->query(
    "SELECT type, COUNT(*) AS total FROM interaction_logs GROUP BY type ORDER BY total DESC"
)->fetchAll();

// Top customers by interaction count
$topCustomers = $pdo->query(
    'SELECT c.full_name, c.status, COUNT(il.id) AS total
     FROM customers c
     LEFT JOIN interaction_logs il ON il.customer_id = c.id
     GROUP BY c.id ORDER BY total DESC LIMIT 10'
)->fetchAll();

// Recent activity: last 7 days by day
$dailyActivity = $pdo->query(
    "SELECT DATE(logged_at) AS day, COUNT(*) AS total
     FROM interaction_logs
     WHERE logged_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY day ORDER BY day ASC"
)->fetchAll();

// Agents performance
$agentStats = $pdo->query(
    'SELECT u.full_name, COUNT(il.id) AS total
     FROM users u
     LEFT JOIN interaction_logs il ON il.user_id = u.id
     GROUP BY u.id ORDER BY total DESC'
)->fetchAll();
?>

<div class="mb-6">
  <h2 class="text-2xl font-extrabold text-gray-800">Reports &amp; Analytics</h2>
  <p class="text-sm text-gray-500">Overview of your CRM data and activity</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
  <?php
  $cards = [
    ['Total Customers',   $totalCustomers,    'bg-blue-600'],
    ['Active',            $activeCustomers,   'bg-green-600'],
    ['Inactive',          $inactiveCustomers, 'bg-gray-500'],
    ['Leads',             $leadsCount,        'bg-yellow-500'],
    ['Total Interactions',$totalLogs,         'bg-purple-600'],
  ];
  foreach ($cards as [$label, $val, $bg]):
  ?>
  <div class="<?= $bg ?> text-white rounded-xl p-4 shadow text-center">
    <div class="text-2xl font-extrabold"><?= number_format($val) ?></div>
    <div class="text-xs opacity-80 mt-1 font-medium"><?= $label ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-6">

  <!-- Interactions by Type -->
  <div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-bold text-gray-700 mb-4">Interactions by Type</h3>
    <?php if ($byType): foreach ($byType as $row):
      $pct = $totalLogs > 0 ? round(($row['total'] / $totalLogs) * 100) : 0;
      $barColor = ['call'=>'bg-blue-500','email'=>'bg-indigo-500','meeting'=>'bg-green-500','note'=>'bg-gray-400'];
      $bc = $barColor[$row['type']] ?? 'bg-gray-400';
    ?>
    <div class="mb-3">
      <div class="flex justify-between text-sm mb-1">
        <span class="font-semibold capitalize text-gray-700"><?= e($row['type']) ?></span>
        <span class="text-gray-500"><?= $row['total'] ?> &nbsp;(<?= $pct ?>%)</span>
      </div>
      <div class="w-full bg-gray-100 rounded-full h-2.5">
        <div class="<?= $bc ?> h-2.5 rounded-full" style="width:<?= $pct ?>%"></div>
      </div>
    </div>
    <?php endforeach; else: ?>
      <p class="text-sm text-gray-400">No interaction data available yet.</p>
    <?php endif; ?>
  </div>

  <!-- Customer Status Breakdown -->
  <div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-bold text-gray-700 mb-4">Customer Status Breakdown</h3>
    <?php
    $statusData = [
      ['Active',   $activeCustomers,   'bg-green-500'],
      ['Inactive', $inactiveCustomers, 'bg-gray-400'],
      ['Leads',    $leadsCount,        'bg-yellow-400'],
    ];
    foreach ($statusData as [$label, $val, $bc]):
      $pct = $totalCustomers > 0 ? round(($val / $totalCustomers) * 100) : 0;
    ?>
    <div class="mb-3">
      <div class="flex justify-between text-sm mb-1">
        <span class="font-semibold text-gray-700"><?= $label ?></span>
        <span class="text-gray-500"><?= $val ?> &nbsp;(<?= $pct ?>%)</span>
      </div>
      <div class="w-full bg-gray-100 rounded-full h-2.5">
        <div class="<?= $bc ?> h-2.5 rounded-full" style="width:<?= $pct ?>%"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>

<div class="grid md:grid-cols-2 gap-6">

  <!-- Top Customers -->
  <div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-bold text-gray-700 mb-4">Top 10 Customers by Interactions</h3>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500 text-xs uppercase border-b">
          <th class="pb-2 font-semibold">Customer</th>
          <th class="pb-2 font-semibold">Status</th>
          <th class="pb-2 font-semibold text-right">Interactions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($topCustomers): foreach ($topCustomers as $c):
          $badge = ['active'=>'bg-green-100 text-green-700','inactive'=>'bg-gray-100 text-gray-600','lead'=>'bg-yellow-100 text-yellow-700'];
          $cls   = $badge[$c['status']] ?? 'bg-gray-100';
        ?>
        <tr class="border-b last:border-0 hover:bg-gray-50">
          <td class="py-2 font-medium text-gray-800"><?= e($c['full_name']) ?></td>
          <td class="py-2">
            <span class="<?= $cls ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize"><?= e($c['status']) ?></span>
          </td>
          <td class="py-2 text-right font-bold text-blue-600"><?= $c['total'] ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="3" class="py-4 text-center text-gray-400">No data available.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Agent Performance -->
  <div class="bg-white rounded-xl shadow p-6">
    <h3 class="font-bold text-gray-700 mb-4">Agent Performance</h3>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500 text-xs uppercase border-b">
          <th class="pb-2 font-semibold">Agent</th>
          <th class="pb-2 font-semibold text-right">Interactions Logged</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($agentStats): foreach ($agentStats as $a): ?>
        <tr class="border-b last:border-0 hover:bg-gray-50">
          <td class="py-2 font-medium text-gray-800"><?= e($a['full_name']) ?></td>
          <td class="py-2 text-right font-bold text-purple-600"><?= $a['total'] ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="2" class="py-4 text-center text-gray-400">No data available.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

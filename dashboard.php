<?php
$pageTitle = 'Dashboard';
$page      = 'dashboard';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$pdo      = getDB();
$total    = (int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$active   = (int) $pdo->query("SELECT COUNT(*) FROM customers WHERE status='active'")->fetchColumn();
$leads    = (int) $pdo->query("SELECT COUNT(*) FROM customers WHERE status='lead'")->fetchColumn();
$logCount = (int) $pdo->query('SELECT COUNT(*) FROM interaction_logs')->fetchColumn();

$recentCustomers = $pdo->query(
    'SELECT full_name, status, company, created_at FROM customers ORDER BY created_at DESC LIMIT 6'
)->fetchAll();

$recentLogs = $pdo->query(
    'SELECT il.subject, il.type, il.logged_at, c.full_name AS customer_name
     FROM interaction_logs il
     JOIN customers c ON c.id = il.customer_id
     ORDER BY il.logged_at DESC LIMIT 5'
)->fetchAll();

$flash = flashGet('success');
?>

<?php if ($flash): ?>
  <div class="mb-4 bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded-lg">
    &#10003; <?= e($flash) ?>
  </div>
<?php endif; ?>

<div class="mb-6">
  <h2 class="text-2xl font-extrabold text-gray-800">Dashboard</h2>
  <p class="text-sm text-gray-500">Welcome back, <strong><?= e($user['full_name']) ?></strong>. Here is your overview.</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
  <?php
  $cards = [
    ['Total Customers',   $total,    'from-blue-600 to-blue-700',   '&#128101;'],
    ['Active Customers',  $active,   'from-green-500 to-green-600', '&#10003;'],
    ['Leads',             $leads,    'from-yellow-500 to-orange-500','&#127919;'],
    ['Total Interactions',$logCount, 'from-purple-500 to-purple-700','&#128172;'],
  ];
  foreach ($cards as [$label, $val, $grad, $icon]):
  ?>
  <div class="bg-gradient-to-br <?= $grad ?> text-white rounded-xl p-5 shadow-md">
    <div class="text-3xl mb-2"><?= $icon ?></div>
    <div class="text-3xl font-extrabold leading-none mb-1"><?= number_format($val) ?></div>
    <div class="text-sm opacity-80 font-medium"><?= $label ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="grid md:grid-cols-2 gap-6">

  <!-- Recent Customers -->
  <div class="bg-white rounded-xl shadow p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-bold text-gray-700 text-base">Recent Customers</h3>
      <a href="/customers.php" class="text-blue-600 text-sm font-medium hover:underline">View All &rarr;</a>
    </div>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500 text-xs uppercase border-b">
          <th class="pb-2 font-semibold">Name</th>
          <th class="pb-2 font-semibold">Status</th>
          <th class="pb-2 font-semibold">Added</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentCustomers): foreach ($recentCustomers as $r): ?>
        <tr class="border-b last:border-0 hover:bg-gray-50 transition">
          <td class="py-2.5 font-medium text-gray-800"><?= e($r['full_name']) ?></td>
          <td class="py-2.5">
            <?php
            $badge = [
              'active'   => 'bg-green-100 text-green-700',
              'inactive' => 'bg-gray-100 text-gray-600',
              'lead'     => 'bg-yellow-100 text-yellow-700',
            ];
            $cls = $badge[$r['status']] ?? 'bg-gray-100 text-gray-600';
            ?>
            <span class="<?= $cls ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
              <?= e($r['status']) ?>
            </span>
          </td>
          <td class="py-2.5 text-gray-400 text-xs"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="3" class="py-6 text-center text-gray-400">No customers added yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Recent Interactions -->
  <div class="bg-white rounded-xl shadow p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-bold text-gray-700 text-base">Recent Interactions</h3>
      <a href="/interactions.php" class="text-blue-600 text-sm font-medium hover:underline">View All &rarr;</a>
    </div>
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-gray-500 text-xs uppercase border-b">
          <th class="pb-2 font-semibold">Customer</th>
          <th class="pb-2 font-semibold">Type</th>
          <th class="pb-2 font-semibold">Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentLogs): foreach ($recentLogs as $l): ?>
        <tr class="border-b last:border-0 hover:bg-gray-50 transition">
          <td class="py-2.5 font-medium text-gray-800"><?= e($l['customer_name']) ?></td>
          <td class="py-2.5">
            <?php
            $typeBadge = [
              'call'    => 'bg-blue-100 text-blue-700',
              'email'   => 'bg-indigo-100 text-indigo-700',
              'meeting' => 'bg-green-100 text-green-700',
              'note'    => 'bg-gray-100 text-gray-600',
            ];
            $tc = $typeBadge[$l['type']] ?? 'bg-gray-100 text-gray-600';
            ?>
            <span class="<?= $tc ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
              <?= e($l['type']) ?>
            </span>
          </td>
          <td class="py-2.5 text-gray-400 text-xs"><?= date('M d, Y', strtotime($l['logged_at'])) ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="3" class="py-6 text-center text-gray-400">No interactions logged yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

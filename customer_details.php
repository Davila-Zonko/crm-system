<?php
$id = (int)($_GET['id'] ?? 0);
require_once __DIR__ . '/config/database.php';

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    header('Location: /customers.php');
    exit;
}

$pageTitle = 'Customer Details';
$page      = 'customers';
require_once __DIR__ . '/includes/header.php';

$logs = $pdo->prepare(
    'SELECT il.*, u.full_name AS agent_name
     FROM interaction_logs il
     JOIN users u ON u.id = il.user_id
     WHERE il.customer_id = ?
     ORDER BY il.logged_at DESC'
);
$logs->execute([$id]);
$interactions = $logs->fetchAll();

$flash = flashGet('success');
?>

<?php if ($flash): ?>
  <div class="mb-4 bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded-lg">
    &#10003; <?= e($flash) ?>
  </div>
<?php endif; ?>

<div class="mb-6 flex items-center gap-3">
  <a href="/customers.php" class="text-blue-600 hover:underline text-sm">&larr; Back to Customers</a>
  <span class="text-gray-300">|</span>
  <h2 class="text-2xl font-extrabold text-gray-800">Customer Details</h2>
</div>

<div class="grid md:grid-cols-3 gap-6 mb-6">

  <!-- Info card -->
  <div class="md:col-span-1 bg-white rounded-xl shadow p-6">
    <div class="flex items-center gap-3 mb-4">
      <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-extrabold text-xl">
        <?= strtoupper(mb_substr($customer['full_name'], 0, 1)) ?>
      </div>
      <div>
        <h3 class="font-bold text-gray-800 text-base"><?= e($customer['full_name']) ?></h3>
        <?php
        $badge = ['active'=>'bg-green-100 text-green-700','inactive'=>'bg-gray-100 text-gray-600','lead'=>'bg-yellow-100 text-yellow-700'];
        $cls   = $badge[$customer['status']] ?? 'bg-gray-100 text-gray-600';
        ?>
        <span class="<?= $cls ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
          <?= e($customer['status']) ?>
        </span>
      </div>
    </div>
    <dl class="text-sm space-y-2">
      <div class="flex gap-2">
        <dt class="text-gray-400 w-20 shrink-0">Email</dt>
        <dd class="text-gray-700 font-medium"><?= e($customer['email'] ?? '—') ?></dd>
      </div>
      <div class="flex gap-2">
        <dt class="text-gray-400 w-20 shrink-0">Phone</dt>
        <dd class="text-gray-700 font-medium"><?= e($customer['phone'] ?? '—') ?></dd>
      </div>
      <div class="flex gap-2">
        <dt class="text-gray-400 w-20 shrink-0">Company</dt>
        <dd class="text-gray-700 font-medium"><?= e($customer['company'] ?? '—') ?></dd>
      </div>
      <div class="flex gap-2">
        <dt class="text-gray-400 w-20 shrink-0">Added</dt>
        <dd class="text-gray-700 font-medium"><?= date('M d, Y', strtotime($customer['created_at'])) ?></dd>
      </div>
    </dl>
    <?php if ($customer['notes']): ?>
    <div class="mt-4 pt-4 border-t">
      <p class="text-xs text-gray-400 font-semibold uppercase mb-1">Notes</p>
      <p class="text-sm text-gray-600"><?= nl2br(e($customer['notes'])) ?></p>
    </div>
    <?php endif; ?>

    <div class="mt-5 flex gap-2">
      <a href="/customer_form.php?id=<?= $customer['id'] ?>"
         class="flex-1 text-center bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold px-3 py-2 rounded-lg transition">
        Edit
      </a>
      <a href="/actions/delete_customer.php?id=<?= $customer['id'] ?>"
         onclick="return confirm('Delete this customer and all their interaction logs?')"
         class="flex-1 text-center bg-red-50 hover:bg-red-100 text-red-600 text-sm font-bold px-3 py-2 rounded-lg transition">
        Delete
      </a>
    </div>
  </div>

  <!-- Interactions panel -->
  <div class="md:col-span-2 bg-white rounded-xl shadow p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-bold text-gray-700 text-base">Interaction History (<?= count($interactions) ?>)</h3>
      <a href="/interactions.php?customer_id=<?= $customer['id'] ?>&action=add"
         class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
        + Log Interaction
      </a>
    </div>

    <?php if ($interactions): foreach ($interactions as $log): ?>
    <?php
    $typeBadge = [
      'call'    => 'bg-blue-100 text-blue-700',
      'email'   => 'bg-indigo-100 text-indigo-700',
      'meeting' => 'bg-green-100 text-green-700',
      'note'    => 'bg-gray-100 text-gray-600',
    ];
    $tc = $typeBadge[$log['type']] ?? 'bg-gray-100 text-gray-600';
    ?>
    <div class="border rounded-lg p-4 mb-3 hover:bg-gray-50 transition">
      <div class="flex items-start justify-between gap-2 mb-1">
        <div class="flex items-center gap-2">
          <span class="<?= $tc ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize"><?= e($log['type']) ?></span>
          <span class="font-semibold text-sm text-gray-800"><?= e($log['subject'] ?? '(No subject)') ?></span>
        </div>
        <span class="text-xs text-gray-400 shrink-0"><?= date('M d, Y H:i', strtotime($log['logged_at'])) ?></span>
      </div>
      <?php if ($log['description']): ?>
        <p class="text-sm text-gray-600 mt-1"><?= nl2br(e($log['description'])) ?></p>
      <?php endif; ?>
      <p class="text-xs text-gray-400 mt-1">Logged by <?= e($log['agent_name']) ?></p>
    </div>
    <?php endforeach; else: ?>
    <div class="text-center py-10 text-gray-400">
      <p>No interactions logged for this customer yet.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

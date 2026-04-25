<?php
$pageTitle = 'Interaction Logs';
$page      = 'interactions';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$pdo        = getDB();
$customerId = (int)($_GET['customer_id'] ?? 0);
$typeFilter = $_GET['type'] ?? '';
$showForm   = isset($_GET['action']) && $_GET['action'] === 'add';

// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid         = (int)($_POST['customer_id'] ?? 0);
    $type        = $_POST['type']        ?? 'note';
    $subject     = trim($_POST['subject']     ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$cid || !$subject) {
        $error    = 'Customer and subject are required.';
        $showForm = true;
    } elseif (!in_array($type, ['call','email','meeting','note'])) {
        $error    = 'Invalid interaction type.';
        $showForm = true;
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO interaction_logs (customer_id, user_id, type, subject, description) VALUES (?,?,?,?,?)'
        );
        $stmt->execute([$cid, $user['id'], $type, $subject, $description]);
        flashSet('success', 'Interaction logged successfully.');
        $redir = $cid ? "/customer_details.php?id=$cid" : '/interactions.php';
        header("Location: $redir");
        exit;
    }
}

// Fetch logs
$sql    = 'SELECT il.*, c.full_name AS customer_name, u.full_name AS agent_name
           FROM interaction_logs il
           JOIN customers c ON c.id = il.customer_id
           JOIN users u ON u.id = il.user_id
           WHERE 1=1';
$params = [];
if ($customerId) {
    $sql     .= ' AND il.customer_id = ?';
    $params[] = $customerId;
}
if (in_array($typeFilter, ['call','email','meeting','note'])) {
    $sql     .= ' AND il.type = ?';
    $params[] = $typeFilter;
}
$sql .= ' ORDER BY il.logged_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Customers for dropdown
$allCustomers = $pdo->query('SELECT id, full_name FROM customers ORDER BY full_name ASC')->fetchAll();

$flash = flashGet('success');
?>

<?php if ($flash): ?>
  <div class="mb-4 bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded-lg">
    &#10003; <?= e($flash) ?>
  </div>
<?php endif; ?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-gray-800">Interaction Logs</h2>
    <p class="text-sm text-gray-500"><?= count($logs) ?> interaction(s)</p>
  </div>
  <button onclick="document.getElementById('logForm').classList.toggle('hidden')"
          class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold px-4 py-2 rounded-lg transition">
    + Log Interaction
  </button>
</div>

<!-- Log Form -->
<div id="logForm" class="<?= ($showForm && !$error) ? '' : ($error ? '' : 'hidden') ?> bg-white rounded-xl shadow p-6 mb-6">
  <h3 class="font-bold text-gray-700 mb-4 text-base">Log a New Interaction</h3>

  <?php if ($error): ?>
    <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-sm px-4 py-3 rounded-lg">
      &#9888; <?= e($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="grid md:grid-cols-2 gap-4 mb-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Customer <span class="text-red-500">*</span></label>
        <select name="customer_id" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">Select a customer...</option>
          <?php foreach ($allCustomers as $c): ?>
            <option value="<?= $c['id'] ?>"
              <?= ((int)($_POST['customer_id'] ?? $customerId) === (int)$c['id']) ? 'selected':'' ?>>
              <?= e($c['full_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Type</label>
        <select name="type"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-blue-500">
          <?php foreach (['call'=>'Call','email'=>'Email','meeting'=>'Meeting','note'=>'Note'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($_POST['type'] ?? 'note') === $val ? 'selected':'' ?>>
              <?= $label ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-gray-700 mb-1">Subject <span class="text-red-500">*</span></label>
        <input type="text" name="subject"
               value="<?= e($_POST['subject'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="Brief description of the interaction"/>
      </div>
      <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-gray-700 mb-1">Description / Notes</label>
        <textarea name="description" rows="3"
                  class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                         focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Additional details..."><?= e($_POST['description'] ?? '') ?></textarea>
      </div>
    </div>
    <div class="flex gap-3">
      <button type="submit"
              class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-5 py-2.5 rounded-lg transition text-sm">
        Save Interaction
      </button>
      <button type="button" onclick="document.getElementById('logForm').classList.add('hidden')"
              class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-2.5 rounded-lg transition text-sm">
        Cancel
      </button>
    </div>
  </form>
</div>

<!-- Filter -->
<form method="GET" class="flex flex-wrap gap-2 mb-4 bg-white p-4 rounded-xl shadow">
  <select name="type"
          class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <option value="">All Types</option>
    <?php foreach (['call'=>'Call','email'=>'Email','meeting'=>'Meeting','note'=>'Note'] as $val => $label): ?>
      <option value="<?= $val ?>" <?= $typeFilter === $val ? 'selected':'' ?>><?= $label ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
    Filter
  </button>
  <?php if ($typeFilter || $customerId): ?>
    <a href="/interactions.php"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
      Clear
    </a>
  <?php endif; ?>
</form>

<!-- Logs table -->
<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
      <tr>
        <th class="px-4 py-3 text-left font-semibold">Customer</th>
        <th class="px-4 py-3 text-left font-semibold">Type</th>
        <th class="px-4 py-3 text-left font-semibold">Subject</th>
        <th class="px-4 py-3 text-left font-semibold">Agent</th>
        <th class="px-4 py-3 text-left font-semibold">Date &amp; Time</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php if ($logs): foreach ($logs as $log):
        $typeBadge = [
          'call'    => 'bg-blue-100 text-blue-700',
          'email'   => 'bg-indigo-100 text-indigo-700',
          'meeting' => 'bg-green-100 text-green-700',
          'note'    => 'bg-gray-100 text-gray-600',
        ];
        $tc = $typeBadge[$log['type']] ?? 'bg-gray-100';
      ?>
      <tr class="hover:bg-gray-50 transition">
        <td class="px-4 py-3 font-semibold text-gray-800">
          <a href="/customer_details.php?id=<?= $log['customer_id'] ?>"
             class="hover:text-blue-600 hover:underline">
            <?= e($log['customer_name']) ?>
          </a>
        </td>
        <td class="px-4 py-3">
          <span class="<?= $tc ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
            <?= e($log['type']) ?>
          </span>
        </td>
        <td class="px-4 py-3 text-gray-700"><?= e($log['subject']) ?></td>
        <td class="px-4 py-3 text-gray-500"><?= e($log['agent_name']) ?></td>
        <td class="px-4 py-3 text-gray-400 text-xs"><?= date('M d, Y H:i', strtotime($log['logged_at'])) ?></td>
      </tr>
      <?php endforeach; else: ?>
      <tr>
        <td colspan="5" class="px-4 py-10 text-center text-gray-400">
          No interactions found.
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

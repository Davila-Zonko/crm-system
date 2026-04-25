<?php
$pageTitle = 'Customer List';
$page      = 'customers';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$pdo    = getDB();
$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';

$sql    = 'SELECT * FROM customers WHERE 1=1';
$params = [];
if ($search) {
    $sql   .= ' AND (full_name LIKE ? OR email LIKE ? OR company LIKE ? OR phone LIKE ?)';
    $like   = "%$search%";
    $params = array_merge($params, [$like, $like, $like, $like]);
}
if (in_array($status, ['active','inactive','lead'])) {
    $sql     .= ' AND status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

$flash = flashGet('success');
?>

<?php if ($flash): ?>
  <div class="mb-4 bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded-lg">
    &#10003; <?= e($flash) ?>
  </div>
<?php endif; ?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div>
    <h2 class="text-2xl font-extrabold text-gray-800">Customer List</h2>
    <p class="text-sm text-gray-500"><?= count($customers) ?> record(s) found</p>
  </div>
  <a href="/customer_form.php"
     class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold px-4 py-2 rounded-lg transition">
    + Add Customer
  </a>
</div>

<!-- Filters -->
<form method="GET" class="flex flex-wrap gap-2 mb-5 bg-white p-4 rounded-xl shadow">
  <input type="text" name="q" value="<?= e($search) ?>"
         placeholder="Search by name, email, company..."
         class="flex-1 min-w-[200px] border border-gray-300 rounded-lg px-3 py-2 text-sm
                focus:outline-none focus:ring-2 focus:ring-blue-500"/>
  <select name="status"
          class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    <option value="">All Statuses</option>
    <option value="active"   <?= $status==='active'   ? 'selected':'' ?>>Active</option>
    <option value="inactive" <?= $status==='inactive' ? 'selected':'' ?>>Inactive</option>
    <option value="lead"     <?= $status==='lead'     ? 'selected':'' ?>>Lead</option>
  </select>
  <button type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
    Search
  </button>
  <?php if ($search || $status): ?>
    <a href="/customers.php"
       class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
      Clear
    </a>
  <?php endif; ?>
</form>

<!-- Table -->
<div class="bg-white rounded-xl shadow overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
      <tr>
        <th class="px-4 py-3 text-left font-semibold">#</th>
        <th class="px-4 py-3 text-left font-semibold">Full Name</th>
        <th class="px-4 py-3 text-left font-semibold">Email</th>
        <th class="px-4 py-3 text-left font-semibold">Phone</th>
        <th class="px-4 py-3 text-left font-semibold">Company</th>
        <th class="px-4 py-3 text-left font-semibold">Status</th>
        <th class="px-4 py-3 text-left font-semibold">Added</th>
        <th class="px-4 py-3 text-center font-semibold">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <?php if ($customers): foreach ($customers as $i => $c): ?>
      <tr class="hover:bg-gray-50 transition">
        <td class="px-4 py-3 text-gray-400"><?= $i + 1 ?></td>
        <td class="px-4 py-3 font-semibold text-gray-800">
          <a href="/customer_details.php?id=<?= $c['id'] ?>" class="hover:text-blue-700 hover:underline">
            <?= e($c['full_name']) ?>
          </a>
        </td>
        <td class="px-4 py-3 text-gray-600"><?= e($c['email'] ?? '—') ?></td>
        <td class="px-4 py-3 text-gray-600"><?= e($c['phone'] ?? '—') ?></td>
        <td class="px-4 py-3 text-gray-600"><?= e($c['company'] ?? '—') ?></td>
        <td class="px-4 py-3">
          <?php
          $badge = [
            'active'   => 'bg-green-100 text-green-700',
            'inactive' => 'bg-gray-100 text-gray-600',
            'lead'     => 'bg-yellow-100 text-yellow-700',
          ];
          $cls = $badge[$c['status']] ?? 'bg-gray-100';
          ?>
          <span class="<?= $cls ?> px-2 py-0.5 rounded-full text-xs font-semibold capitalize">
            <?= e($c['status']) ?>
          </span>
        </td>
        <td class="px-4 py-3 text-gray-400 text-xs"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
        <td class="px-4 py-3 text-center">
          <div class="flex items-center justify-center gap-2">
            <a href="/customer_details.php?id=<?= $c['id'] ?>"
               class="text-blue-600 hover:underline text-xs font-medium">View</a>
            <a href="/customer_form.php?id=<?= $c['id'] ?>"
               class="text-yellow-600 hover:underline text-xs font-medium">Edit</a>
            <a href="/actions/delete_customer.php?id=<?= $c['id'] ?>"
               onclick="return confirm('Are you sure you want to delete this customer? This action cannot be undone.')"
               class="text-red-500 hover:underline text-xs font-medium">Delete</a>
          </div>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr>
        <td colspan="8" class="px-4 py-10 text-center text-gray-400">
          No customers found. <a href="/customer_form.php" class="text-blue-600 hover:underline">Add your first customer.</a>
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

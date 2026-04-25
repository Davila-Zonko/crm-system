<?php
$isEdit    = false;
$customer  = ['full_name'=>'','email'=>'','phone'=>'','company'=>'','status'=>'lead','notes'=>''];
$id        = (int)($_GET['id'] ?? 0);

require_once __DIR__ . '/config/database.php';

if ($id) {
    $pdo  = getDB();
    $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
    $stmt->execute([$id]);
    $existing = $stmt->fetch();
    if ($existing) {
        $isEdit   = true;
        $customer = $existing;
    }
}

$pageTitle = $isEdit ? 'Edit Customer' : 'Add Customer';
$page      = 'customers';
require_once __DIR__ . '/includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $company   = trim($_POST['company']   ?? '');
    $status    = $_POST['status']         ?? 'lead';
    $notes     = trim($_POST['notes']     ?? '');
    $editId    = (int)($_POST['id']       ?? 0);

    if (!$full_name) {
        $error = 'Full name is required.';
    } elseif ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!in_array($status, ['active','inactive','lead'])) {
        $error = 'Invalid status selected.';
    } else {
        $pdo = getDB();
        if ($editId) {
            $stmt = $pdo->prepare(
                'UPDATE customers SET full_name=?, email=?, phone=?, company=?, status=?, notes=? WHERE id=?'
            );
            $stmt->execute([$full_name, $email ?: null, $phone ?: null, $company ?: null, $status, $notes, $editId]);
            flashSet('success', 'Customer updated successfully.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO customers (full_name, email, phone, company, status, notes, created_by)
                 VALUES (?,?,?,?,?,?,?)'
            );
            $stmt->execute([$full_name, $email ?: null, $phone ?: null, $company ?: null, $status, $notes, $user['id']]);
            flashSet('success', 'Customer added successfully.');
        }
        header('Location: /customers.php');
        exit;
    }
    // Re-populate form on error
    $customer = compact('full_name','email','phone','company','status','notes');
    $customer['id'] = $editId;
}
?>

<div class="mb-6 flex items-center gap-3">
  <a href="/customers.php" class="text-blue-600 hover:underline text-sm">&larr; Back to Customers</a>
  <span class="text-gray-300">|</span>
  <h2 class="text-2xl font-extrabold text-gray-800"><?= $isEdit ? 'Edit Customer' : 'Add New Customer' ?></h2>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
  <?php if ($error): ?>
    <div class="mb-5 bg-red-50 border border-red-300 text-red-700 text-sm px-4 py-3 rounded-lg">
      &#9888; <?= e($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <?php if ($isEdit): ?>
      <input type="hidden" name="id" value="<?= (int)$customer['id'] ?>"/>
    <?php endif; ?>

    <div class="grid md:grid-cols-2 gap-4 mb-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
        <input type="text" name="full_name" required
               value="<?= e($customer['full_name']) ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="Jane Smith"/>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
        <input type="email" name="email"
               value="<?= e($customer['email'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="jane@example.com"/>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
        <input type="text" name="phone"
               value="<?= e($customer['phone'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="+1 555 000 0000"/>
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Company</label>
        <input type="text" name="company"
               value="<?= e($customer['company'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="Acme Corp"/>
      </div>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
      <select name="status"
              class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                     focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="lead"     <?= ($customer['status']??'lead')==='lead'     ? 'selected':'' ?>>Lead</option>
        <option value="active"   <?= ($customer['status']??'')==='active'       ? 'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($customer['status']??'')==='inactive'     ? 'selected':'' ?>>Inactive</option>
      </select>
    </div>

    <div class="mb-6">
      <label class="block text-sm font-semibold text-gray-700 mb-1">Notes</label>
      <textarea name="notes" rows="4"
                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Additional notes about this customer..."><?= e($customer['notes'] ?? '') ?></textarea>
    </div>

    <div class="flex gap-3">
      <button type="submit"
              class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-6 py-2.5 rounded-lg transition text-sm">
        <?= $isEdit ? 'Update Customer' : 'Add Customer' ?>
      </button>
      <a href="/customers.php"
         class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-6 py-2.5 rounded-lg transition text-sm">
        Cancel
      </a>
    </div>
  </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

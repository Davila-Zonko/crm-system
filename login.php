<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) { header('Location: /dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            header('Location: /dashboard.php');
            exit;
        } else {
            $error = 'Invalid email address or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CMR APP &ndash; Sign In</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 flex items-center justify-center px-4">

<div class="w-full max-w-md">

  <!-- Branding -->
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-2xl mb-4">
      <svg class="w-9 h-9 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 17v-2a4 4 0 014-4h4M3 21v-2a4 4 0 014-4h4M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
      </svg>
    </div>
    <h1 class="text-3xl font-extrabold text-white tracking-wide">CMR APP</h1>
    <p class="text-blue-300 text-sm mt-1">Customer Management &amp; Relations</p>
  </div>

  <!-- Card -->
  <div class="bg-white rounded-2xl shadow-2xl p-8">
    <h2 class="text-xl font-bold text-gray-800 mb-1 text-center">Welcome Back</h2>
    <p class="text-sm text-gray-400 text-center mb-6">Sign in to access your account</p>

    <?php if ($error): ?>
      <div class="mb-5 flex items-start gap-2 bg-red-50 border border-red-300 text-red-700 text-sm px-4 py-3 rounded-lg">
        <span class="mt-0.5">&#9888;</span>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email Address</label>
        <input id="email" type="email" name="email" required autocomplete="email"
               value="<?= e($_POST['email'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="you@example.com"/>
      </div>

      <div class="mb-6">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"/>
      </div>

      <button type="submit"
              class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 rounded-lg
                     transition text-sm tracking-wide">
        Sign In
      </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
      Don&apos;t have an account?
      <a href="/signup.php" class="text-blue-700 font-semibold hover:underline">Create one here</a>
    </p>
  </div>

  <p class="text-center text-xs text-blue-300 mt-6">
    &copy; <?= date('Y') ?> CMR APP. All rights reserved.
  </p>
</div>
</body>
</html>

<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) { header('Location: /dashboard.php'); exit; }

$error   = '';
$success = '';
$input   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input['full_name'] = trim($_POST['full_name'] ?? '');
    $input['email']     = trim($_POST['email']     ?? '');
    $password           = trim($_POST['password']  ?? '');
    $confirm            = trim($_POST['confirm']   ?? '');

    if (!$input['full_name'] || !$input['email'] || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match. Please try again.';
    } else {
        $pdo = getDB();
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$input['email']]);
        if ($chk->fetch()) {
            $error = 'An account with this email address already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $ins  = $pdo->prepare('INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)');
            $ins->execute([$input['full_name'], $input['email'], $hash]);
            $success = true;
            $input   = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CMR APP &ndash; Create Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 flex items-center justify-center px-4 py-10">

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
    <h2 class="text-xl font-bold text-gray-800 mb-1 text-center">Create Your Account</h2>
    <p class="text-sm text-gray-400 text-center mb-6">Fill in the details below to get started</p>

    <?php if ($error): ?>
      <div class="mb-5 flex items-start gap-2 bg-red-50 border border-red-300 text-red-700 text-sm px-4 py-3 rounded-lg">
        <span class="mt-0.5">&#9888;</span>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="mb-5 bg-green-50 border border-green-300 text-green-700 text-sm px-4 py-4 rounded-lg text-center">
        <p class="font-bold text-base mb-1">Account Created Successfully!</p>
        <p class="mb-3">Your account is ready. You can now sign in.</p>
        <a href="/login.php"
           class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-2 rounded-lg transition">
          Go to Sign In
        </a>
      </div>
    <?php else: ?>
    <form method="POST" novalidate>
      <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="full_name">Full Name</label>
        <input id="full_name" type="text" name="full_name" required autocomplete="name"
               value="<?= e($input['full_name'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="John Doe"/>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email Address</label>
        <input id="email" type="email" name="email" required autocomplete="email"
               value="<?= e($input['email'] ?? '') ?>"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="you@example.com"/>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="password">
          Password
          <span class="font-normal text-gray-400">(minimum 8 characters)</span>
        </label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"/>
      </div>

      <div class="mb-6">
        <label class="block text-sm font-semibold text-gray-700 mb-1" for="confirm">Confirm Password</label>
        <input id="confirm" type="password" name="confirm" required autocomplete="new-password"
               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm
                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"/>
      </div>

      <button type="submit"
              class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 rounded-lg
                     transition text-sm tracking-wide">
        Create Account
      </button>
    </form>
    <?php endif; ?>

    <p class="text-center text-sm text-gray-500 mt-6">
      Already have an account?
      <a href="/login.php" class="text-blue-700 font-semibold hover:underline">Sign in here</a>
    </p>
  </div>

  <p class="text-center text-xs text-blue-300 mt-6">
    &copy; <?= date('Y') ?> CMR APP. All rights reserved.
  </p>
</div>
</body>
</html>

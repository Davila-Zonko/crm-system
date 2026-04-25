<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();
$user = currentUser();
$page = $page ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>CMR APP &ndash; <?= e($pageTitle ?? 'Dashboard') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { 50:'#eff6ff', 500:'#3b82f6', 600:'#2563eb', 700:'#1d4ed8', 800:'#1e40af', 900:'#1e3a8a' }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

<!-- Navigation -->
<header class="bg-brand-800 text-white shadow-lg">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="/dashboard.php" class="flex items-center gap-2 font-extrabold text-xl tracking-wide">
      <svg class="w-7 h-7 text-blue-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 17v-2a4 4 0 014-4h4M3 21v-2a4 4 0 014-4h4M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
      </svg>
      CMR APP
    </a>
    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
      <a href="/dashboard.php"    class="px-3 py-1.5 rounded hover:bg-brand-700 transition <?= $page==='dashboard'   ? 'bg-brand-700':'' ?>">Dashboard</a>
      <a href="/customers.php"    class="px-3 py-1.5 rounded hover:bg-brand-700 transition <?= $page==='customers'   ? 'bg-brand-700':'' ?>">Customers</a>
      <a href="/interactions.php" class="px-3 py-1.5 rounded hover:bg-brand-700 transition <?= $page==='interactions'? 'bg-brand-700':'' ?>">Interaction Logs</a>
      <a href="/reports.php"      class="px-3 py-1.5 rounded hover:bg-brand-700 transition <?= $page==='reports'     ? 'bg-brand-700':'' ?>">Reports</a>
    </nav>
    <div class="flex items-center gap-3 text-sm">
      <span class="hidden md:inline text-blue-200">Hello, <?= e($user['full_name']) ?></span>
      <a href="/actions/logout.php"
         class="bg-white text-brand-800 font-semibold px-3 py-1 rounded hover:bg-blue-50 transition">
        Logout
      </a>
    </div>
  </div>
</header>

<main class="flex-1 max-w-7xl mx-auto w-full px-4 py-6">

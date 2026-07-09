<?php
require_once dirname(__DIR__) . '/config/config.php';

if (!empty($_SESSION['admin_id'])) redirect(APP_URL . '/admin/dashboard.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expirée, veuillez réessayer.';
    } else {
        $res = admin_login($_POST['username'] ?? '', $_POST['password'] ?? '');
        if ($res['ok']) {
            redirect(APP_URL . '/admin/dashboard.php');
        } else {
            $error = $res['error'];
        }
    }
}

$pageTitle = "Espace administration";
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-ink-900 min-h-screen flex items-center justify-center px-6 relative overflow-hidden">
  <div class="mesh-hero"></div>
  <div class="grain-overlay"></div>
  <div class="absolute inset-0 opacity-40" style="background:radial-gradient(ellipse at 80% 10%, rgba(201,162,39,.18), transparent 55%), radial-gradient(ellipse at 10% 90%, rgba(22,56,107,.6), transparent 60%);"></div>
  <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size:44px 44px;"></div>

  <a href="<?= APP_URL ?>/public/index.php" class="absolute top-8 left-8 text-white/60 hover:text-white text-sm flex items-center gap-2 z-10">
    ← Retour à l'accueil
  </a>

  <div class="dark-card w-full max-w-md p-9 relative z-10">
    <div class="text-center mb-8">
      <div class="seal mx-auto">
        <svg viewBox="0 0 24 24" fill="none" stroke="#0A1628" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.6 5.3 5.9.8-4.2 4.1 1 5.8L12 16.9 6.7 19l1-5.8-4.2-4.1 5.9-.8L12 3z"/></svg>
      </div>
      <h1 class="font-display text-2xl font-semibold text-white mt-5">Espace administration</h1>
      <p class="text-sm text-white/60 mt-1">Gestion des bénéficiaires, certifications &amp; attestations.</p>
    </div>

    <?php if ($error): ?>
      <div class="bg-red-500/10 border border-red-400/30 text-red-300 text-sm rounded-xl px-4 py-3 mb-5"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div>
        <label class="text-xs font-semibold text-gold-300 uppercase tracking-wide">Identifiant</label>
        <input type="text" name="username" required autofocus placeholder="admin"
          class="w-full mt-2 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div>
        <label class="text-xs font-semibold text-gold-300 uppercase tracking-wide">Mot de passe</label>
        <input type="password" name="password" required placeholder="••••••••"
          class="w-full mt-2 px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <button class="btn-gold w-full justify-center mt-2">Accéder au tableau de bord</button>
    </form>

    <p class="text-xs text-center text-white/30 mt-6 font-mono">Démo : admin / avadel2026</p>
  </div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

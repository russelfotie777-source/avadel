<?php
require_once dirname(__DIR__) . '/config/config.php';

if (!empty($_SESSION['student_id'])) redirect(APP_URL . '/student/dashboard.php');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expirée, veuillez réessayer.';
    } else {
        $res = student_login($_POST['matricule'] ?? '', $_POST['nom'] ?? '');
        if ($res['ok']) {
            redirect(APP_URL . '/student/dashboard.php');
        } else {
            $error = $res['error'];
        }
    }
}

$pageTitle = "Espace étudiant";
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-ink-900 min-h-screen flex items-center justify-center px-6 relative overflow-hidden">
  <div class="mesh-hero"></div>
  <div class="grain-overlay"></div>
  <div class="absolute inset-0 opacity-40" style="background:radial-gradient(ellipse at 20% 10%, rgba(201,162,39,.18), transparent 55%), radial-gradient(ellipse at 90% 90%, rgba(22,56,107,.6), transparent 60%);"></div>
  <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px); background-size:44px 44px;"></div>

  <a href="<?= APP_URL ?>/public/index.php" class="absolute top-8 left-8 text-white/60 hover:text-white text-sm flex items-center gap-2 z-10">
    ← Retour à l'accueil
  </a>

  <div class="glass-card lift w-full max-w-md p-9 relative z-10" style="background:rgba(255,255,255,.92)">
    <div class="text-center mb-8">
      <img src="<?= APP_URL ?>/assets/img/logo.jpg" class="w-16 h-16 rounded-full mx-auto ring-4 ring-gold-500/30 object-cover">
      <h1 class="font-display text-2xl font-semibold text-ink-900 mt-4">Espace étudiant</h1>
      <p class="text-sm text-muted mt-1">Connectez-vous avec votre matricule pré-inscrit par votre établissement.</p>
    </div>

    <?php if ($error): ?>
      <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('info')): ?>
      <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5"><?= e($msg) ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div>
        <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Matricule</label>
        <input type="text" name="matricule" required autofocus placeholder="Ex : 23A001"
          class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500 font-mono">
      </div>
      <div>
        <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Nom de famille</label>
        <input type="text" name="nom" required placeholder="Ex : KAMGUE"
          class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <button class="btn-gold w-full justify-center mt-2">Se connecter</button>
    </form>

    <p class="text-xs text-center text-muted mt-6">Vous n'êtes pas encore pré-inscrit ? Rapprochez-vous du service administratif de votre établissement.</p>
  </div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

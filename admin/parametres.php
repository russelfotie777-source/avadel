<?php
require_once dirname(__DIR__) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$success = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? '')) {
    $form = $_POST['form'] ?? '';

    if ($form === 'settings') {
        $keys = ['prix_certification_diplome', 'prix_attestation', 'devise', 'ai_external_api_key'];
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        foreach ($keys as $k) {
            $stmt->execute([$k, trim($_POST[$k] ?? '')]);
        }
        $success = "Paramètres mis à jour avec succès.";
    }

    if ($form === 'password') {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $valid = password_verify($current, $admin['password_hash']) || $current === $admin['password_hash'];
        if (!$valid) {
            $error = "Mot de passe actuel incorrect.";
        } elseif (strlen($new) < 6) {
            $error = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } else {
            $db->prepare("UPDATE admins SET password_hash = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_BCRYPT), $admin['id']]);
            $success = "Mot de passe mis à jour avec succès.";
        }
    }
}

$settingsRows = $db->query("SELECT * FROM settings")->fetchAll();
$settings = [];
foreach ($settingsRows as $r) $settings[$r['setting_key']] = $r['setting_value'];

$pageTitle = "Paramètres";
$active = 'parametres';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Paramètres";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-3xl mx-auto space-y-6">
      <?php if ($success): ?><div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3"><?= e($error) ?></div><?php endif; ?>

      <div class="glass-card lift p-7" style="background:#fff">
        <h3 class="font-display text-lg text-ink-900 mb-1">Tarification</h3>
        <p class="text-sm text-muted mb-5">Ces montants sont indicatifs et peuvent servir de base le modèle économique.</p>
        <form method="post" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="form" value="settings">
          <div class="grid grid-cols-3 gap-3">
            <div><label class="text-xs text-muted">Certification diplôme</label>
              <input name="prix_certification_diplome" value="<?= e($settings['prix_certification_diplome'] ?? '2500') ?>" class="w-full mt-1 px-4 py-3 rounded-xl border border-ink-900/15"></div>
            <div><label class="text-xs text-muted">Génération attestation</label>
              <input name="prix_attestation" value="<?= e($settings['prix_attestation'] ?? '1500') ?>" class="w-full mt-1 px-4 py-3 rounded-xl border border-ink-900/15"></div>
            <div><label class="text-xs text-muted">Devise</label>
              <input name="devise" value="<?= e($settings['devise'] ?? 'FCFA') ?>" class="w-full mt-1 px-4 py-3 rounded-xl border border-ink-900/15"></div>
          </div>
          <div>
            <label class="text-xs text-muted">Clé API IA externe (optionnelle — Anthropic)</label>
            <input name="ai_external_api_key" value="<?= e($settings['ai_external_api_key'] ?? '') ?>" placeholder="sk-ant-... (laisser vide pour utiliser le moteur local)"
              class="w-full mt-1 px-4 py-3 rounded-xl border border-ink-900/15 font-mono text-xs">
            <p class="text-xs text-muted mt-1.5">Sans clé, Avadel utilise son moteur de génération de texte local (aucune dépendance externe).</p>
          </div>
          <button class="btn-gold">Enregistrer</button>
        </form>
      </div>

      <div class="glass-card lift p-7" style="background:#fff">
        <h3 class="font-display text-lg text-ink-900 mb-5">Changer le mot de passe administrateur</h3>
        <form method="post" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="form" value="password">
          <input type="password" name="current_password" placeholder="Mot de passe actuel" required class="w-full px-4 py-3 rounded-xl border border-ink-900/15">
          <input type="password" name="new_password" placeholder="Nouveau mot de passe" required class="w-full px-4 py-3 rounded-xl border border-ink-900/15">
          <button class="btn-navy">Mettre à jour</button>
        </form>
      </div>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

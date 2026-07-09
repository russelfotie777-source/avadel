<?php
require_once dirname(__DIR__) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$logs = $db->query("SELECT l.*, a.username FROM activity_logs l LEFT JOIN admins a ON a.id = l.admin_id ORDER BY l.created_at DESC LIMIT 100")->fetchAll();
$verifications = $db->query("
    SELECT v.*, c.hash, d.filiere, s.nom, s.prenom
    FROM verifications v
    JOIN certifications c ON c.id = v.certification_id
    JOIN diplomas d ON d.id = c.diploma_id
    JOIN students s ON s.id = d.student_id
    ORDER BY v.verified_at DESC LIMIT 50
")->fetchAll();

$pageTitle = "Journal d'activité";
$active = 'logs';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Journal d'activité";
      $topbarSubtitle = "Traçabilité complète des actions administratives et vérifications publiques";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-6xl mx-auto space-y-8">

      <div>
        <h2 class="font-display text-lg text-ink-900 mb-4">Actions administratives</h2>
        <div class="glass-card lift overflow-hidden" style="background:#fff">
          <table class="w-full text-sm">
            <thead class="bg-paper-dim text-ink-800/70 text-xs uppercase tracking-wide">
              <tr><th class="text-left px-5 py-3">Action</th><th class="text-left px-5 py-3">Détails</th><th class="text-left px-5 py-3">Admin</th><th class="text-left px-5 py-3">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-ink-900/5">
              <?php foreach ($logs as $l): ?>
              <tr class="table-row-hover">
                <td class="px-5 py-3"><span class="pill bg-ink-900/5 text-ink-800 border-transparent"><?= e($l['action']) ?></span></td>
                <td class="px-5 py-3 text-muted"><?= e($l['details']) ?></td>
                <td class="px-5 py-3"><?= e($l['username'] ?? 'Système') ?></td>
                <td class="px-5 py-3 text-xs text-muted"><?= e($l['created_at']) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($logs)): ?><tr><td colspan="4" class="text-center py-8 text-muted">Aucune activité enregistrée.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div>
        <h2 class="font-display text-lg text-ink-900 mb-4">Vérifications publiques récentes</h2>
        <div class="glass-card lift overflow-hidden" style="background:#fff">
          <table class="w-full text-sm">
            <thead class="bg-paper-dim text-ink-800/70 text-xs uppercase tracking-wide">
              <tr><th class="text-left px-5 py-3">Diplôme</th><th class="text-left px-5 py-3">Bénéficiaire</th><th class="text-left px-5 py-3">IP vérificateur</th><th class="text-left px-5 py-3">Résultat</th><th class="text-left px-5 py-3">Date</th></tr>
            </thead>
            <tbody class="divide-y divide-ink-900/5">
              <?php foreach ($verifications as $v): ?>
              <tr class="table-row-hover">
                <td class="px-5 py-3"><?= e($v['filiere']) ?></td>
                <td class="px-5 py-3"><?= e($v['nom'].' '.$v['prenom']) ?></td>
                <td class="px-5 py-3 font-mono text-xs"><?= e($v['verifier_ip']) ?></td>
                <td class="px-5 py-3"><span class="pill <?= $v['result']==='valid' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-gray-100 text-gray-600 border-gray-300' ?>"><?= e($v['result']) ?></span></td>
                <td class="px-5 py-3 text-xs text-muted"><?= e($v['verified_at']) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($verifications)): ?><tr><td colspan="5" class="text-center py-8 text-muted">Aucune vérification publique pour l'instant.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

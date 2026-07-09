<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

if (isset($_GET['delete']) && csrf_check($_GET['csrf'] ?? '')) {
    $db->prepare("DELETE FROM attestations WHERE id = ?")->execute([(int)$_GET['delete']]);
    flash('success', 'Attestation supprimée.');
    redirect(APP_URL . '/admin/attestations/liste.php');
}

$attestations = $db->query("
    SELECT a.*, s.nom, s.prenom, s.matricule, t.institution_name, t.theme_color_primary, t.theme_color_secondary
    FROM attestations a
    JOIN students s ON s.id = a.student_id
    JOIN attestation_templates t ON t.id = a.template_id
    ORDER BY a.created_at DESC
")->fetchAll();

$pageTitle = "Attestations émises";
$active = 'attestations';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Attestations émises";
      $topbarSubtitle = count($attestations) . " attestation(s)";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-7xl mx-auto space-y-6">
      <?php if ($msg = flash('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3"><?= e($msg) ?></div>
      <?php endif; ?>
      <div class="flex justify-end">
        <a href="<?= APP_URL ?>/admin/attestations/generer.php" class="btn-gold text-sm">+ Générer une attestation</a>
      </div>

      <div class="glass-card lift overflow-hidden" style="background:#fff">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-paper-dim text-ink-800/70 text-xs uppercase tracking-wide">
            <tr>
              <th class="text-left px-5 py-3.5">Bénéficiaire</th>
              <th class="text-left px-5 py-3.5">Certification</th>
              <th class="text-left px-5 py-3.5">Institution</th>
              <th class="text-left px-5 py-3.5">Statut</th>
              <th class="text-right px-5 py-3.5">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-ink-900/5">
            <?php foreach ($attestations as $a): $badge = badge_statut($a['blockchain_status']); ?>
            <tr class="table-row-hover">
              <td class="px-5 py-3.5">
                <p class="font-medium text-ink-900"><?= e($a['nom'].' '.$a['prenom']) ?></p>
                <p class="text-xs text-muted font-mono"><?= e($a['matricule']) ?></p>
              </td>
              <td class="px-5 py-3.5"><?= e($a['intitule_certification']) ?> <?php if ($a['ai_customized']): ?><span class="text-cyan-600">✨</span><?php endif; ?></td>
              <td class="px-5 py-3.5"><?= e($a['institution_name']) ?></td>
              <td class="px-5 py-3.5">
                <?php if ($a['hash']): ?>
                  <span class="pill <?= $a['blockchain_status']==='confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-amber-50 text-amber-700 border-amber-300' ?>">
                    <span class="pulse-dot <?= $a['blockchain_status']!=='confirmed' ? 'amber' : '' ?>"></span> <?= e($badge[0]) ?>
                  </span>
                <?php else: ?>
                  <a href="<?= APP_URL ?>/admin/attestations/certifier.php?id=<?= $a['id'] ?>" class="pill bg-blue-50 text-blue-700 border-blue-300">Certifier</a>
                <?php endif; ?>
              </td>
              <td class="px-5 py-3.5 text-right whitespace-nowrap">
                <a href="<?= APP_URL ?>/admin/attestations/certificat.php?id=<?= $a['id'] ?>" class="text-gold-700 text-xs hover:underline mr-3">Voir</a>
                <a href="?delete=<?= $a['id'] ?>&csrf=<?= csrf_token() ?>" onclick="return confirm('Supprimer cette attestation ?')" class="text-red-500 text-xs hover:underline">Supprimer</a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($attestations)): ?>
              <tr><td colspan="5" class="text-center py-10 text-muted">Aucune attestation émise pour l'instant.</td></tr>
            <?php endif; ?>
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

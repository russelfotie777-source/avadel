<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$stmt = $db->prepare("SELECT a.*, t.institution_name, t.theme_color_primary, t.theme_color_secondary
                       FROM attestations a JOIN attestation_templates t ON t.id = a.template_id
                       WHERE a.student_id = ? ORDER BY a.created_at DESC");
$stmt->execute([$student['id']]);
$attestations = $stmt->fetchAll();

$pageTitle = "Mes attestations";
$active = 'attestations';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/student_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Mes attestations";
      $topbarSubtitle = count($attestations) . " attestation(s) reçue(s)";
      $userType = 'student'; $userId = $student['id']; $userLabel = $student['prenom'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-5xl mx-auto">
      <?php if (empty($attestations)): ?>
        <div class="glass-card lift p-12 text-center" style="background:#fff">
          <p class="text-muted">Vous n'avez pas encore reçu d'attestation. Elles sont émises par les académies et instituts privés partenaires.</p>
        </div>
      <?php else: ?>
      <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($attestations as $a): $badge = badge_statut($a['blockchain_status']); ?>
        <div class="cert-frame p-7" style="--cert-secondary:<?= e($a['theme_color_secondary']) ?>; background:#fff;">
          <div class="cert-corner tl" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
          <div class="cert-corner tr" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
          <div class="cert-corner bl" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
          <div class="cert-corner br" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
          <div class="relative z-10 text-center py-3">
            <p class="font-mono text-[10px] uppercase tracking-widest" style="color:<?= e($a['theme_color_primary']) ?>99">Attestation</p>
            <h3 class="font-display text-xl mt-2" style="color:<?= e($a['theme_color_primary']) ?>"><?= e($a['intitule_certification']) ?></h3>
            <p class="text-xs text-muted mt-1"><?= e($a['institution_name']) ?></p>
            <?php if ($a['ai_customized']): ?><span class="inline-block mt-3 pill bg-cyan-50 border-cyan-300 text-cyan-700">✨ Personnalisé par IA</span><?php endif; ?>
            <p class="text-xs text-muted mt-4"><?= e(format_date_fr($a['date_obtention'])) ?> <?= $a['mention'] ? '· ' . e($a['mention']) : '' ?></p>
            <div class="mt-5 flex gap-2 justify-center flex-wrap">
              <a href="<?= APP_URL ?>/student/certificat-attestation.php?id=<?= $a['id'] ?>" class="btn-navy text-xs !py-2 !px-4">Voir / Télécharger</a>
              <?php if ($a['hash']): ?><a href="<?= APP_URL ?>/public/verify.php?code=<?= e($a['hash']) ?>" target="_blank" class="btn-outline-light !text-ink-900 !border-ink-900/20 text-xs !py-2 !px-4">Vérifier</a><?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

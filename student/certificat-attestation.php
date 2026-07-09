<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT a.*, t.* , a.id as attestation_id FROM attestations a
                       JOIN attestation_templates t ON t.id = a.template_id
                       WHERE a.id = ? AND a.student_id = ? LIMIT 1");
$stmt->execute([$id, $student['id']]);
$a = $stmt->fetch();
if (!$a) { flash('info', "Attestation introuvable."); redirect(APP_URL . '/student/mes-attestations.php'); }

$verifyUrl = $a['hash'] ? APP_URL . '/public/verify.php?code=' . $a['hash'] : null;
$pageTitle = "Attestation — " . $a['intitule_certification'];
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper-dim min-h-screen">
<div class="no-print"><?php include __DIR__ . '/../includes/templates/public_nav.php'; ?></div>

<div class="max-w-5xl mx-auto px-6 pt-32 pb-10 no-print flex items-center justify-between flex-wrap gap-4">
  <a href="<?= APP_URL ?>/student/mes-attestations.php" class="text-ink-900/60 hover:text-ink-900 text-sm">← Retour à mes attestations</a>
  <div class="flex gap-3">
    <button id="downloadBtn" class="btn-gold text-sm">Télécharger en PDF</button>
    <?php if ($verifyUrl): ?><a href="<?= e($verifyUrl) ?>" target="_blank" class="btn-navy text-sm">Vérifier</a><?php endif; ?>
  </div>
</div>

<div class="max-w-5xl mx-auto px-6 pb-24">
  <div id="certificateEl" class="cert-frame shadow-2xl p-12 md:p-16" style="--cert-secondary:<?= e($a['theme_color_secondary']) ?>; background:linear-gradient(160deg,#fff,<?= e($a['theme_color_accent']) ?>33); aspect-ratio:1.414/1; font-family:'<?= e($a['font_family']) ?>',serif;">
    <div class="cert-corner tl" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
    <div class="cert-corner tr" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
    <div class="cert-corner bl" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>
    <div class="cert-corner br" style="border-color:<?= e($a['theme_color_secondary']) ?>"></div>

    <div class="relative z-10 h-full flex flex-col items-center justify-between text-center">
      <div>
        <p class="font-mono text-[11px] tracking-[0.25em] uppercase" style="color:<?= e($a['theme_color_primary']) ?>99"><?= e($a['institution_name']) ?></p>
        <h1 class="font-display text-4xl md:text-5xl mt-4" style="color:<?= e($a['theme_color_primary']) ?>">Attestation</h1>
        <p class="mt-2 text-lg" style="color:<?= e($a['theme_color_primary']) ?>CC"><?= e($a['intitule_certification']) ?></p>
      </div>

      <div class="max-w-2xl">
        <div class="seal mx-auto mb-5" style="background: radial-gradient(circle at 35% 30%, <?= e($a['theme_color_secondary']) ?>, <?= e($a['theme_color_primary']) ?> 100%);">
          <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <p class="font-display text-3xl" style="color:<?= e($a['theme_color_primary']) ?>"><?= e($student['prenom'] . ' ' . $student['nom']) ?></p>
        <p class="text-sm mt-4 leading-relaxed" style="color:<?= e($a['theme_color_primary']) ?>AA"><?= e($a['description_competences']) ?></p>
        <?php if ($a['ai_customized']): ?><span class="inline-block mt-4 pill bg-cyan-50 border-cyan-300 text-cyan-700">✨ Personnalisé par intelligence artificielle Avadel</span><?php endif; ?>
      </div>

      <div class="w-full flex items-end justify-between">
        <div class="text-left">
          <?php if ($a['hash']): ?>
          <p class="font-mono text-[10px]" style="color:<?= e($a['theme_color_primary']) ?>80">HASH DE CERTIFICATION</p>
          <p class="font-mono text-xs break-all max-w-[220px]" style="color:<?= e($a['theme_color_primary']) ?>CC"><?= e($a['hash']) ?></p>
          <?php endif; ?>
          <?php if (!empty($a['signataire_nom'])): ?>
          <p class="text-sm mt-3 font-semibold" style="color:<?= e($a['theme_color_primary']) ?>"><?= e($a['signataire_nom']) ?></p>
          <p class="text-xs" style="color:<?= e($a['theme_color_primary']) ?>99"><?= e($a['signataire_titre']) ?></p>
          <?php endif; ?>
        </div>
        <?php if (!empty($a['qr_code_path'])): ?>
        <img src="<?= APP_URL ?>/<?= e($a['qr_code_path']) ?>" alt="QR de vérification" class="w-24 h-24" onerror="this.style.display='none'">
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
document.getElementById('downloadBtn').addEventListener('click', async () => {
  const btn = document.getElementById('downloadBtn');
  btn.disabled = true; btn.textContent = 'Génération en cours…';
  await downloadAndSaveCertificatePdf('certificateEl', {
    type: 'attestation', id: <?= (int)$a['attestation_id'] ?>, filename: 'attestation-<?= e(slugify($student['nom'])) ?>.pdf',
  });
  btn.disabled = false; btn.textContent = 'Télécharger en PDF';
  avadelToast('Attestation téléchargée avec succès.', 'success');
});
</script>
</body>
</html>

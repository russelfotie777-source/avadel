<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$diplomaId = (int)($_GET['diploma_id'] ?? 0);
$stmt = $db->prepare("SELECT d.*, c.* , d.id as diploma_id FROM diplomas d
                       JOIN certifications c ON c.diploma_id = d.id
                       WHERE d.id = ? AND d.student_id = ? LIMIT 1");
$stmt->execute([$diplomaId, $student['id']]);
$data = $stmt->fetch();
if (!$data) { flash('info', "Certificat introuvable."); redirect(APP_URL . '/student/mes-diplomes.php'); }

$verifyUrl = APP_URL . '/public/verify.php?code=' . $data['hash'];

$pageTitle = "Certificat — " . $data['filiere'];
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper-dim min-h-screen">
<div class="no-print">
  <?php include __DIR__ . '/../includes/templates/public_nav.php'; ?>
</div>

<div class="max-w-5xl mx-auto px-6 pt-32 pb-16 no-print flex items-center justify-between flex-wrap gap-4">
  <a href="<?= APP_URL ?>/student/mes-diplomes.php" class="text-ink-900/60 hover:text-ink-900 text-sm">← Retour à mes diplômes</a>
  <div class="flex gap-3">
    <button id="downloadBtn" class="btn-gold text-sm">Télécharger en PDF</button>
    <a href="<?= e($verifyUrl) ?>" target="_blank" class="btn-navy text-sm">Page de vérification publique</a>
  </div>
</div>

<div class="max-w-5xl mx-auto px-6 pb-24">
  <div id="certificateEl" class="cert-frame shadow-2xl p-12 md:p-16" style="--cert-secondary:#C9A227; background:linear-gradient(160deg,#fff,#FBF8F0); aspect-ratio:1.414/1;">
    <div class="cert-corner tl"></div><div class="cert-corner tr"></div>
    <div class="cert-corner bl"></div><div class="cert-corner br"></div>

    <div class="relative z-10 h-full flex flex-col items-center justify-between text-center">
      <div>
        <img src="<?= APP_URL ?>/assets/img/logo.jpg" class="w-16 h-16 rounded-full mx-auto ring-4 ring-gold-500/30 object-cover mb-4">
        <p class="font-mono text-[11px] tracking-[0.25em] text-ink-800/50 uppercase">Certificat Numérique Avadel</p>
        <h1 class="font-display text-4xl md:text-5xl text-ink-900 mt-4">Diplôme de <?= e($data['niveau']) ?></h1>
        <p class="text-ink-800/70 mt-2 text-lg"><?= e($data['filiere']) ?><?= $data['specialite'] ? ' — ' . e($data['specialite']) : '' ?></p>
      </div>

      <div>
        <div class="seal mx-auto mb-4"><svg viewBox="0 0 24 24" fill="none" stroke="#0A1628" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
        <p class="font-display text-3xl text-ink-900"><?= e($student['prenom'] . ' ' . $student['nom']) ?></p>
        <p class="text-sm text-ink-800/60 mt-2"><?= e($data['institution']) ?> · Session <?= e($data['annee_academique']) ?> · Mention <?= e($data['mention'] ?: '—') ?></p>
      </div>

      <div class="w-full flex items-end justify-between">
        <div class="text-left">
          <p class="font-mono text-[10px] text-ink-800/50">HASH DE CERTIFICATION</p>
          <p class="font-mono text-xs text-ink-800/80 break-all max-w-[220px]"><?= e($data['hash']) ?></p>
          <p class="font-mono text-[10px] text-ink-800/50 mt-2">BLOC #<?= e($data['block_number']) ?> · <?= e(APP_CHAIN_NAME) ?></p>
        </div>
        <img src="<?= APP_URL ?>/<?= e($data['qr_code_path']) ?>" alt="QR de vérification" class="w-24 h-24" onerror="this.style.display='none'">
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
    type: 'diploma', id: <?= (int)$data['id'] ?>, filename: 'diplome-certifie-<?= e(slugify($student['nom'])) ?>.pdf',
  });
  btn.disabled = false; btn.textContent = 'Télécharger en PDF';
  avadelToast('Certificat téléchargé avec succès.', 'success');
});
</script>
</body>
</html>

<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$stmt = $db->prepare("SELECT d.*, c.id as cert_id, c.hash, c.blockchain_status, c.block_number, c.qr_code_path
                       FROM diplomas d LEFT JOIN certifications c ON c.diploma_id = d.id
                       WHERE d.student_id = ? ORDER BY d.created_at DESC");
$stmt->execute([$student['id']]);
$diplomas = $stmt->fetchAll();

$pageTitle = "Mes diplômes";
$active = 'diplomes';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/student_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Mes diplômes";
      $topbarSubtitle = count($diplomas) . " diplôme(s) enregistré(s) par votre établissement";
      $userType = 'student'; $userId = $student['id']; $userLabel = $student['prenom'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-5xl mx-auto space-y-6">
      <?php if (empty($diplomas)): ?>
        <div class="glass-card lift p-12 text-center" style="background:#fff">
          <p class="text-muted">Aucun diplôme n'a encore été enregistré à votre nom. Rapprochez-vous du service administratif de votre établissement.</p>
        </div>
      <?php endif; ?>

      <?php foreach ($diplomas as $d): $badge = badge_statut($d['blockchain_status'] ?? ''); ?>
      <div class="glass-card lift p-6 md:p-7" style="background:#fff" data-diploma-id="<?= $d['id'] ?>">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <div class="flex items-center gap-3 flex-wrap">
              <h3 class="font-display text-xl text-ink-900"><?= e($d['niveau']) ?> — <?= e($d['filiere']) ?></h3>
              <?php if ($d['cert_id']): ?>
                <span class="pill <?= $d['blockchain_status'] === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-amber-50 text-amber-700 border-amber-300' ?>">
                  <span class="pulse-dot <?= $d['blockchain_status'] !== 'confirmed' ? 'amber' : '' ?>"></span> <?= e($badge[0]) ?>
                </span>
              <?php endif; ?>
            </div>
            <p class="text-sm text-muted mt-1"><?= e($d['institution']) ?> · <?= e($d['specialite'] ?: '—') ?> · <?= e($d['annee_academique']) ?></p>
            <p class="text-xs text-muted mt-1">Mention <?= e($d['mention'] ?: '—') ?> <?= $d['moyenne'] ? '· Moyenne ' . e($d['moyenne']).'/20' : '' ?></p>
          </div>

          <div class="flex flex-wrap gap-2">
            <?php if (empty($d['diplome_original_path'])): ?>
              <form class="upload-diploma-form flex items-center gap-2" data-diploma-id="<?= $d['id'] ?>">
                <label class="btn-navy cursor-pointer text-sm !py-2.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3"/></svg>
                  <span>Déposer mon diplôme (PDF)</span>
                  <input type="file" name="fichier" accept="application/pdf" class="hidden">
                </label>
              </form>
            <?php elseif (!$d['cert_id']): ?>
              <button class="btn-gold text-sm !py-2.5 request-cert-btn" data-diploma-id="<?= $d['id'] ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Demander la certification
              </button>
            <?php elseif ($d['blockchain_status'] === 'confirmed'): ?>
              <a href="<?= APP_URL ?>/student/certificat.php?diploma_id=<?= $d['id'] ?>" class="btn-navy text-sm !py-2.5">Voir le certificat</a>
              <a href="<?= APP_URL ?>/public/verify.php?code=<?= e($d['hash']) ?>" target="_blank" class="btn-outline-light !text-ink-900 !border-ink-900/20 text-sm !py-2.5">Page de vérification</a>
            <?php else: ?>
              <span class="text-sm text-amber-700 flex items-center gap-2 px-3">
                <span class="mining-block"></span><span class="mining-block"></span><span class="mining-block"></span>
                Minage en cours…
              </span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Zone de statut de la transaction (remplie dynamiquement) -->
        <div class="cert-status-zone mt-4"></div>
      </div>
      <?php endforeach; ?>
    </main>
  </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
document.querySelectorAll('.upload-diploma-form input[type=file]').forEach(input => {
  input.addEventListener('change', async (e) => {
    const form = e.target.closest('.upload-diploma-form');
    const diplomaId = form.getAttribute('data-diploma-id');
    const file = e.target.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('fichier', file);
    fd.append('diploma_id', diplomaId);
    avadelToast('Envoi du diplôme en cours…', 'info');
    try {
      const res = await fetch(window.AVADEL_BASE_URL + '/api/upload-diplome.php', { method: 'POST', body: fd });
      const json = await res.json();
      if (json.ok) { avadelToast(json.message, 'success'); setTimeout(() => location.reload(), 900); }
      else avadelToast(json.error || 'Erreur lors du dépôt.', 'error');
    } catch (err) { avadelToast('Erreur réseau.', 'error'); }
  });
});

document.querySelectorAll('.request-cert-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const diplomaId = parseInt(btn.getAttribute('data-diploma-id'), 10);
    const card = btn.closest('[data-diploma-id]');
    const zone = card.querySelector('.cert-status-zone');
    btn.disabled = true;
    btn.classList.add('opacity-60');

    runCertificationFlow(diplomaId, {
      onStep: (label) => {
        zone.innerHTML = `<div class="flex items-center gap-3 text-sm text-ink-800 bg-paper-dim rounded-xl px-4 py-3">
          <span class="mining-block"></span><span class="mining-block"></span><span class="mining-block"></span>
          <span>${label}</span></div>`;
      },
      onSuccess: (result) => {
        avadelToast('🎉 Diplôme certifié avec succès sur le bloc #' + result.block_number, 'success');
        setTimeout(() => location.reload(), 1200);
      },
      onError: (msg) => {
        avadelToast(msg, 'error');
        btn.disabled = false; btn.classList.remove('opacity-60');
        zone.innerHTML = '';
      },
    });
  });
});
</script>
</body>
</html>

<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT a.*, s.nom, s.prenom FROM attestations a JOIN students s ON s.id = a.student_id WHERE a.id = ?");
$stmt->execute([$id]);
$att = $stmt->fetch();
if (!$att) { flash('info', 'Attestation introuvable.'); redirect(APP_URL . '/admin/attestations/liste.php'); }

$alreadyCertified = !empty($att['hash']);

$pageTitle = "Certification en cours";
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-ink-900 min-h-screen flex items-center justify-center px-6">
  <div class="dark-card p-10 max-w-lg w-full text-center">
    <div class="grain-overlay"></div>
    <?php if ($alreadyCertified): ?>
      <div class="w-16 h-16 rounded-full bg-emerald-500/15 text-emerald-300 flex items-center justify-center mx-auto text-3xl mb-5">✓</div>
      <h1 class="font-display text-2xl text-white">Attestation déjà certifiée</h1>
      <a href="<?= APP_URL ?>/admin/attestations/certificat.php?id=<?= $id ?>" class="btn-gold w-full justify-center mt-6">Voir l'attestation</a>
    <?php else: ?>
      <div class="flex justify-center gap-2 mb-6">
        <span class="mining-block"></span><span class="mining-block"></span><span class="mining-block"></span><span class="mining-block"></span>
      </div>
      <h1 class="font-display text-2xl text-white">Certification sur <?= e(APP_CHAIN_NAME) ?></h1>
      <p class="text-white/60 text-sm mt-2" id="stepLabel">Initialisation…</p>
      <p class="text-white/40 text-xs mt-6">Attestation pour <?= e($att['prenom'] . ' ' . $att['nom']) ?> — <?= e($att['intitule_certification']) ?></p>
    <?php endif; ?>
  </div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<?php if (!$alreadyCertified): ?>
<script>
runAttestationCertificationFlow(<?= $id ?>, {
  onStep: (label) => { document.getElementById('stepLabel').textContent = label; },
  onSuccess: (result) => {
    document.getElementById('stepLabel').textContent = 'Confirmé sur le bloc #' + result.block_number + ' 🎉';
    setTimeout(() => { window.location.href = window.AVADEL_BASE_URL + '/admin/attestations/certificat.php?id=<?= $id ?>'; }, 1400);
  },
  onError: (msg) => {
    document.getElementById('stepLabel').textContent = 'Erreur : ' + msg;
  },
});
</script>
<?php endif; ?>
</body>
</html>

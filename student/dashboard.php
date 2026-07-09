<?php
require_once dirname(__DIR__) . '/config/config.php';
require_student();
$student = current_student();
$db = getDB();

$stmt = $db->prepare("SELECT d.*, c.hash, c.blockchain_status, c.id as cert_id FROM diplomas d LEFT JOIN certifications c ON c.diploma_id = d.id WHERE d.student_id = ? ORDER BY d.created_at DESC");
$stmt->execute([$student['id']]);
$diplomas = $stmt->fetchAll();

$stmtA = $db->prepare("SELECT a.* FROM attestations a WHERE a.student_id = ? ORDER BY a.created_at DESC");
$stmtA->execute([$student['id']]);
$attestations = $stmtA->fetchAll();

$nbCertifies = count(array_filter($diplomas, fn($d) => $d['blockchain_status'] === 'confirmed'));
$nbEnAttente = count($diplomas) - $nbCertifies;

$pageTitle = "Tableau de bord";
$active = 'dashboard';
include __DIR__ . '/../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../includes/templates/student_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Bonjour, " . $student['prenom'] . " 👋";
      $topbarSubtitle = "Matricule " . $student['matricule'];
      $userType = 'student'; $userId = $student['id']; $userLabel = $student['prenom'];
      include __DIR__ . '/../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-6xl mx-auto">
      <div class="grid sm:grid-cols-3 gap-5 mb-8">
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Diplômes enregistrés</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><?= count($diplomas) ?></p>
        </div>
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Certifiés sur AvadelChain</p>
          <p class="font-display text-3xl text-emerald-600 mt-2"><?= $nbCertifies ?></p>
        </div>
        <div class="reveal glass-card lift p-6" style="background:#fff">
          <p class="text-xs uppercase tracking-wide text-muted">Attestations reçues</p>
          <p class="font-display text-3xl text-ink-900 mt-2"><?= count($attestations) ?></p>
        </div>
      </div>

      <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 glass-card lift p-6" style="background:#fff">
          <div class="flex items-center justify-between mb-5">
            <h2 class="font-display text-lg text-ink-900">Mes diplômes récents</h2>
            <a href="<?= APP_URL ?>/student/mes-diplomes.php" class="text-sm text-gold-700 font-medium hover:underline">Tout voir →</a>
          </div>
          <?php if (empty($diplomas)): ?>
            <p class="text-sm text-muted py-8 text-center">Aucun diplôme enregistré pour l'instant. Contactez votre établissement si vous pensez que c'est une erreur.</p>
          <?php else: foreach (array_slice($diplomas, 0, 4) as $d): $badge = badge_statut($d['blockchain_status'] ?? 'pending'); ?>
            <div class="flex items-center justify-between py-3.5 border-b border-ink-900/5 last:border-0">
              <div>
                <p class="font-medium text-ink-900"><?= e($d['niveau']) ?> — <?= e($d['filiere']) ?></p>
                <p class="text-xs text-muted mt-0.5"><?= e($d['institution']) ?> · <?= e($d['annee_academique']) ?></p>
              </div>
              <span class="pill <?= $d['blockchain_status'] === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : ($d['hash'] ? 'bg-amber-50 text-amber-700 border-amber-300' : 'bg-gray-100 text-gray-500 border-gray-300') ?>">
                <?= $d['hash'] ? e($badge[0]) : 'Non soumis' ?>
              </span>
            </div>
          <?php endforeach; endif; ?>
        </div>

        <div class="dark-card p-6">
          <h2 class="font-display text-lg text-white mb-4">Comment certifier mon diplôme ?</h2>
          <ol class="text-sm text-white/70 space-y-3 list-decimal list-inside">
            <li>Rendez-vous dans « Mes diplômes »</li>
            <li>Déposez le PDF de votre diplôme officiel</li>
            <li>Cliquez sur « Demander la certification »</li>
            <li>Recevez votre QR code de vérification</li>
          </ol>
          <a href="<?= APP_URL ?>/student/mes-diplomes.php" class="btn-gold w-full justify-center mt-6">Accéder à mes diplômes</a>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>

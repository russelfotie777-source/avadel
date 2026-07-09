<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$studentFilter = (int)($_GET['student_id'] ?? 0);

$formError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $formError = "Session expirée, réessayez.";
    } else {
        $sid = (int)($_POST['student_id'] ?? 0);
        $filiere = trim($_POST['filiere'] ?? '');
        $niveau = trim($_POST['niveau'] ?? '');
        if (!$sid || $filiere === '' || $niveau === '') {
            $formError = "Bénéficiaire, filière et niveau sont obligatoires.";
        } else {
            $stmt = $db->prepare("INSERT INTO diplomas
                (student_id, institution, filiere, specialite, niveau, annee_academique, session, date_delivrance, mention, moyenne, credits_ects, grade, statut, created_at)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?, 'en_attente', NOW())");
            $stmt->execute([
                $sid,
                trim($_POST['institution'] ?? '') ?: 'IUT Douala',
                $filiere,
                trim($_POST['specialite'] ?? '') ?: null,
                $niveau,
                trim($_POST['annee_academique'] ?? '') ?: date('Y').'-'.(date('Y')+1),
                trim($_POST['session'] ?? '') ?: 'Normale',
                trim($_POST['date_delivrance'] ?? '') ?: date('Y-m-d'),
                trim($_POST['mention'] ?? '') ?: null,
                $_POST['moyenne'] !== '' ? (float)$_POST['moyenne'] : null,
                $_POST['credits_ects'] !== '' ? (int)$_POST['credits_ects'] : null,
                trim($_POST['grade'] ?? '') ?: null,
            ]);
            log_activity($admin['id'], 'add_diploma', "Ajout diplôme pour étudiant #$sid");
            flash('success', "Diplôme enregistré avec succès.");
            redirect(APP_URL . '/admin/diplomes/liste.php' . ($studentFilter ? '?student_id='.$studentFilter : ''));
        }
    }
}

$sql = "SELECT d.*, s.nom, s.prenom, s.matricule, c.id as cert_id, c.hash, c.blockchain_status, c.block_number
        FROM diplomas d JOIN students s ON s.id = d.student_id
        LEFT JOIN certifications c ON c.diploma_id = d.id";
$params = [];
if ($studentFilter) { $sql .= " WHERE d.student_id = ?"; $params[] = $studentFilter; }
$sql .= " ORDER BY d.created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$diplomas = $stmt->fetchAll();

$students = $db->query("SELECT id, matricule, nom, prenom FROM students ORDER BY nom")->fetchAll();

$pageTitle = "Diplômes";
$active = 'diplomes';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Diplômes";
      $topbarSubtitle = count($diplomas) . " diplôme(s)" . ($studentFilter ? " — filtré" : "");
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-7xl mx-auto space-y-6">
      <?php if ($msg = flash('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3"><?= e($msg) ?></div>
      <?php endif; ?>

      <div class="flex items-center justify-between">
        <?php if ($studentFilter): ?>
          <a href="<?= APP_URL ?>/admin/diplomes/liste.php" class="text-sm text-muted hover:text-ink-900">← Voir tous les diplômes</a>
        <?php else: ?><span></span><?php endif; ?>
        <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="btn-gold text-sm">+ Ajouter un diplôme</button>
      </div>

      <div class="glass-card lift overflow-hidden" style="background:#fff">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-paper-dim text-ink-800/70 text-xs uppercase tracking-wide">
            <tr>
              <th class="text-left px-5 py-3.5">Bénéficiaire</th>
              <th class="text-left px-5 py-3.5">Diplôme</th>
              <th class="text-left px-5 py-3.5">Mention</th>
              <th class="text-left px-5 py-3.5">Statut blockchain</th>
              <th class="text-right px-5 py-3.5">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-ink-900/5">
            <?php foreach ($diplomas as $d): $badge = badge_statut($d['blockchain_status'] ?? ''); ?>
            <tr class="table-row-hover" data-diploma-id="<?= $d['id'] ?>">
              <td class="px-5 py-3.5">
                <p class="font-medium text-ink-900"><?= e($d['nom'] . ' ' . $d['prenom']) ?></p>
                <p class="text-xs text-muted font-mono"><?= e($d['matricule']) ?></p>
              </td>
              <td class="px-5 py-3.5"><?= e($d['niveau']) ?> — <?= e($d['filiere']) ?><br><span class="text-xs text-muted"><?= e($d['institution']) ?></span></td>
              <td class="px-5 py-3.5"><?= e($d['mention'] ?: '—') ?></td>
              <td class="px-5 py-3.5">
                <?php if ($d['cert_id']): ?>
                  <span class="pill <?= $d['blockchain_status'] === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-amber-50 text-amber-700 border-amber-300' ?>">
                    <span class="pulse-dot <?= $d['blockchain_status'] !== 'confirmed' ? 'amber' : '' ?>"></span> <?= e($badge[0]) ?>
                  </span>
                <?php elseif (empty($d['diplome_original_path'])): ?>
                  <span class="pill bg-gray-100 text-gray-500 border-gray-300">PDF non déposé</span>
                <?php else: ?>
                  <span class="pill bg-blue-50 text-blue-700 border-blue-300">Prêt à certifier</span>
                <?php endif; ?>
              </td>
              <td class="px-5 py-3.5 text-right whitespace-nowrap cert-status-cell">
                <?php if ($d['cert_id'] && $d['blockchain_status'] === 'confirmed'): ?>
                  <a href="<?= APP_URL ?>/public/verify.php?code=<?= e($d['hash']) ?>" target="_blank" class="text-gold-700 text-xs hover:underline">Vérifier</a>
                <?php elseif (!empty($d['diplome_original_path']) && !$d['cert_id']): ?>
                  <button class="btn-gold !py-1.5 !px-3 text-xs admin-certify-btn" data-diploma-id="<?= $d['id'] ?>">Certifier maintenant</button>
                <?php else: ?>
                  <span class="text-xs text-muted">En attente du dépôt étudiant</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($diplomas)): ?>
              <tr><td colspan="5" class="text-center py-10 text-muted">Aucun diplôme enregistré.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Modal ajout diplôme -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-6 overflow-y-auto">
  <div class="bg-white rounded-2xl w-full max-w-2xl p-7 relative my-10">
    <button onclick="document.getElementById('addModal').classList.add('hidden')" class="absolute top-5 right-5 text-muted hover:text-ink-900">✕</button>
    <h3 class="font-display text-xl text-ink-900 mb-5">Ajouter un diplôme</h3>
    <?php if ($formError): ?><div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-4"><?= e($formError) ?></div><?php endif; ?>
    <form method="post" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <select required name="student_id" class="w-full px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <option value="">— Sélectionner le bénéficiaire —</option>
        <?php foreach ($students as $s): ?>
          <option value="<?= $s['id'] ?>" <?= $studentFilter == $s['id'] ? 'selected' : '' ?>><?= e($s['nom'].' '.$s['prenom'].' ('.$s['matricule'].')') ?></option>
        <?php endforeach; ?>
      </select>
      <div class="grid grid-cols-2 gap-3">
        <input name="institution" placeholder="Établissement (défaut: IUT Douala)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input required name="niveau" placeholder="Niveau (ex: Licence, Master, DUT)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <input required name="filiere" placeholder="Filière" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input name="specialite" placeholder="Spécialité (optionnel)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div class="grid grid-cols-3 gap-3">
        <input name="annee_academique" placeholder="Année (2024-2025)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <select name="session" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
          <option value="Normale">Session normale</option>
          <option value="Rattrapage">Rattrapage</option>
        </select>
        <input type="date" name="date_delivrance" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div class="grid grid-cols-3 gap-3">
        <select name="mention" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
          <option value="">Mention</option>
          <option>Passable</option><option>Assez Bien</option><option>Bien</option><option>Très Bien</option><option>Excellent</option>
        </select>
        <input type="number" step="0.01" min="0" max="20" name="moyenne" placeholder="Moyenne /20" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input type="number" name="credits_ects" placeholder="Crédits ECTS" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <button class="btn-gold w-full justify-center mt-2">Enregistrer le diplôme</button>
    </form>
  </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<?php if ($formError): ?><script>document.getElementById('addModal').classList.remove('hidden');</script><?php endif; ?>
<script>
document.querySelectorAll('.admin-certify-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const diplomaId = parseInt(btn.getAttribute('data-diploma-id'), 10);
    const cell = btn.closest('.cert-status-cell');
    btn.disabled = true;
    runCertificationFlow(diplomaId, {
      onStep: (label) => { cell.innerHTML = `<span class="text-xs text-amber-700">${label}</span>`; },
      onSuccess: (result) => {
        avadelToast('🎉 Diplôme certifié — bloc #' + result.block_number, 'success');
        setTimeout(() => location.reload(), 1000);
      },
      onError: (msg) => { avadelToast(msg, 'error'); btn.disabled = false; },
    });
  });
});
</script>
</body>
</html>

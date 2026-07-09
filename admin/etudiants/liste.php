<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

if (isset($_GET['delete']) && csrf_check($_GET['csrf'] ?? '')) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
    log_activity($admin['id'], 'delete_student', "Suppression étudiant #$id");
    flash('success', 'Étudiant supprimé avec succès.');
    redirect(APP_URL . '/admin/etudiants/liste.php');
}

$formError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $formError = "Session expirée, réessayez.";
    } else {
        $matricule = trim($_POST['matricule'] ?? '');
        $nom = mb_strtoupper(trim($_POST['nom'] ?? ''));
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
        $tel = trim($_POST['telephone'] ?? '') ?: null;
        $niveau = trim($_POST['niveau'] ?? '') ?: null;

        if ($matricule === '' || $nom === '') {
            $formError = "Le matricule et le nom sont obligatoires.";
        } else {
            $check = $db->prepare("SELECT id FROM students WHERE matricule = ?");
            $check->execute([$matricule]);
            if ($check->fetch()) {
                $formError = "Ce matricule existe déjà.";
            } else {
                $stmt = $db->prepare("INSERT INTO students (matricule, nom, prenom, email, telephone, niveau, created_at) VALUES (?,?,?,?,?,?,NOW())");
                $stmt->execute([$matricule, $nom, $prenom, $email, $tel, $niveau]);
                log_activity($admin['id'], 'add_student', "Ajout manuel étudiant $nom $prenom ($matricule)");
                flash('success', "Étudiant $prenom $nom ajouté avec succès.");
                redirect(APP_URL . '/admin/etudiants/liste.php');
            }
        }
    }
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $db->prepare("SELECT * FROM students WHERE matricule LIKE ? OR nom LIKE ? OR prenom LIKE ? ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $db->query("SELECT * FROM students ORDER BY created_at DESC");
}
$students = $stmt->fetchAll();

$pageTitle = "Étudiants";
$active = 'etudiants';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Étudiants / Bénéficiaires";
      $topbarSubtitle = count($students) . " enregistrement(s)";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-7xl mx-auto space-y-6">
      <?php if ($msg = flash('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3"><?= e($msg) ?></div>
      <?php endif; ?>

      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="get" class="flex-1 max-w-md">
          <input type="text" name="q" value="<?= e($search) ?>" placeholder="Rechercher par nom, prénom ou matricule…"
            class="w-full px-5 py-3 rounded-full border border-ink-900/15 bg-white focus:outline-none focus:ring-2 focus:ring-gold-500 text-sm">
        </form>
        <div class="flex gap-3">
          <a href="<?= APP_URL ?>/admin/etudiants/import.php" class="btn-navy text-sm">Import CSV</a>
          <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="btn-gold text-sm">+ Ajouter un étudiant</button>
        </div>
      </div>

      <div class="glass-card lift overflow-hidden" style="background:#fff">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-paper-dim text-ink-800/70 text-xs uppercase tracking-wide">
            <tr>
              <th class="text-left px-5 py-3.5">Matricule</th>
              <th class="text-left px-5 py-3.5">Nom &amp; Prénom</th>
              <th class="text-left px-5 py-3.5">Niveau</th>
              <th class="text-left px-5 py-3.5">Contact</th>
              <th class="text-left px-5 py-3.5">Inscrit le</th>
              <th class="text-right px-5 py-3.5">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-ink-900/5">
            <?php foreach ($students as $s): ?>
            <tr class="table-row-hover">
              <td class="px-5 py-3.5 font-mono text-xs"><?= e($s['matricule']) ?></td>
              <td class="px-5 py-3.5 font-medium text-ink-900"><?= e($s['nom'] . ' ' . $s['prenom']) ?></td>
              <td class="px-5 py-3.5 text-muted"><?= e($s['niveau'] ?: '—') ?></td>
              <td class="px-5 py-3.5 text-muted text-xs"><?= e($s['email'] ?: '—') ?><?= $s['telephone'] ? '<br>'.e($s['telephone']) : '' ?></td>
              <td class="px-5 py-3.5 text-muted text-xs"><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
              <td class="px-5 py-3.5 text-right">
                <a href="<?= APP_URL ?>/admin/diplomes/liste.php?student_id=<?= $s['id'] ?>" class="text-gold-700 text-xs hover:underline mr-3">Diplômes</a>
                <a href="?delete=<?= $s['id'] ?>&csrf=<?= csrf_token() ?>" onclick="return confirm('Supprimer cet étudiant et toutes ses données associées ?')" class="text-red-500 text-xs hover:underline">Supprimer</a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($students)): ?>
              <tr><td colspan="6" class="text-center py-10 text-muted">Aucun étudiant trouvé.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Modal ajout manuel -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-6">
  <div class="bg-white rounded-2xl w-full max-w-lg p-7 relative">
    <button onclick="document.getElementById('addModal').classList.add('hidden')" class="absolute top-5 right-5 text-muted hover:text-ink-900">✕</button>
    <h3 class="font-display text-xl text-ink-900 mb-5">Ajouter un étudiant manuellement</h3>
    <?php if ($formError): ?><div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-4"><?= e($formError) ?></div><?php endif; ?>
    <form method="post" class="space-y-3">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="add">
      <div class="grid grid-cols-2 gap-3">
        <input required name="matricule" placeholder="Matricule" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input name="niveau" placeholder="Niveau (ex: Licence 3)" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <input required name="nom" placeholder="Nom" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
        <input required name="prenom" placeholder="Prénom" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      </div>
      <input type="email" name="email" placeholder="Email (optionnel)" class="w-full px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      <input name="telephone" placeholder="Téléphone (optionnel)" class="w-full px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
      <button class="btn-gold w-full justify-center mt-2">Ajouter l'étudiant</button>
    </form>
  </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<?php if ($formError): ?><script>document.getElementById('addModal').classList.remove('hidden');</script><?php endif; ?>
</body>
</html>

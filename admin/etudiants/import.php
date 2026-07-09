<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$result = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = "Session expirée, réessayez.";
    } else {
        $upload = upload_file('csv_file', UPLOAD_PATH . '/csv', ['csv'], 'import');
        if (!$upload['ok']) {
            $error = $upload['error'];
        } else {
            $importer = new CsvImporter($db);
            $result = $importer->import($upload['path']);
            if ($result['ok']) {
                log_activity($admin['id'], 'import_csv', "Importation de {$result['inserted']} étudiant(s) via CSV ({$result['skipped']} ignoré(s))");
            } else {
                $error = $result['error'];
            }
        }
    }
}

$pageTitle = "Import CSV";
$active = 'import';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Import CSV des étudiants";
      $topbarSubtitle = "Pré-inscription en masse";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>

    <main class="p-6 md:p-8 max-w-3xl mx-auto space-y-6">

      <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if ($result && $result['ok']): ?>
        <div class="glass-card lift p-7 border-emerald-200" style="background:#fff">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">✓</div>
            <h3 class="font-display text-lg text-ink-900">Import terminé</h3>
          </div>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="bg-emerald-50 rounded-xl p-4"><p class="text-emerald-700 text-2xl font-display"><?= $result['inserted'] ?></p><p class="text-muted text-xs mt-1">Étudiants importés</p></div>
            <div class="bg-amber-50 rounded-xl p-4"><p class="text-amber-700 text-2xl font-display"><?= $result['skipped'] ?></p><p class="text-muted text-xs mt-1">Lignes ignorées (doublons/erreurs)</p></div>
          </div>
          <a href="<?= APP_URL ?>/admin/etudiants/liste.php" class="btn-gold w-full justify-center mt-6">Voir la liste des étudiants</a>
        </div>
      <?php endif; ?>

      <div class="glass-card lift p-8" style="background:#fff">
        <h3 class="font-display text-lg text-ink-900 mb-2">Déposer un fichier CSV</h3>
        <p class="text-sm text-muted mb-6">Formats reconnus automatiquement : colonnes <code class="bg-paper-dim px-1.5 py-0.5 rounded">MATRICULE</code>, <code class="bg-paper-dim px-1.5 py-0.5 rounded">NOMS ET PRENOMS</code> (format IUT), ou <code class="bg-paper-dim px-1.5 py-0.5 rounded">matricule, nom, prenom, email, telephone</code>.</p>

        <form method="post" enctype="multipart/form-data" class="space-y-4">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <label class="flex flex-col items-center justify-center gap-3 border-2 border-dashed border-ink-900/20 rounded-2xl py-12 cursor-pointer hover:border-gold-500 hover:bg-gold-100/10 transition" id="dropZone">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-ink-900/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3"/></svg>
            <span class="text-sm text-muted" id="fileLabel">Cliquez ou glissez-déposez votre fichier .csv ici</span>
            <input required type="file" name="csv_file" accept=".csv" class="hidden" id="fileInput">
          </label>
          <button class="btn-gold w-full justify-center">Importer les étudiants</button>
        </form>
      </div>

      <div class="glass-card lift p-6 text-sm text-muted" style="background:#fff">
        <p class="font-semibold text-ink-900 mb-2">💡 Astuce</p>
        <p>Le fichier fourni par l'IUT (<code>MATRICULE, NOMS ET PRENOMS, NIVEAU, SALLE, ETAT</code>) est directement compatible : le premier mot de la colonne « Noms et Prénoms » est utilisé comme nom de famille, le reste comme prénom(s) — exactement comme dans votre base existante.</p>
      </div>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
const fileInput = document.getElementById('fileInput');
fileInput.addEventListener('change', () => {
  document.getElementById('fileLabel').textContent = fileInput.files[0] ? fileInput.files[0].name : 'Cliquez ou glissez-déposez votre fichier .csv ici';
});
</script>
</body>
</html>

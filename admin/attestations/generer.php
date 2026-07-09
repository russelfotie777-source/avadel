<?php
require_once dirname(__DIR__, 2) . '/config/config.php';
require_admin();
$admin = current_admin();
$db = getDB();

$formError = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $formError = "Session expirée, réessayez.";
    } else {
        $studentId = (int)($_POST['student_id'] ?? 0);

        if ($studentId === 0 && !empty($_POST['new_nom'])) {
            $matricule = 'EXT-' . strtoupper(substr(uniqid(), -8));
            $stmt = $db->prepare("INSERT INTO students (matricule, nom, prenom, created_at) VALUES (?,?,?,NOW())");
            $stmt->execute([$matricule, mb_strtoupper(trim($_POST['new_nom'])), trim($_POST['new_prenom'] ?? '')]);
            $studentId = (int)$db->lastInsertId();
        }

        $templateId = (int)($_POST['template_id'] ?? 0);
        $intitule = trim($_POST['intitule_certification'] ?? '');

        if (!$studentId || !$templateId || $intitule === '') {
            $formError = "Bénéficiaire, modèle et intitulé sont obligatoires.";
        } else {
            $stmt = $db->prepare("INSERT INTO attestations
                (student_id, template_id, intitule_certification, description_competences, date_obtention, score_final, mention, ai_customized, created_at)
                VALUES (?,?,?,?,?,?,?,?,NOW())");
            $stmt->execute([
                $studentId,
                $templateId,
                $intitule,
                trim($_POST['description_competences'] ?? '') ?: null,
                trim($_POST['date_obtention'] ?? '') ?: date('Y-m-d'),
                trim($_POST['score_final'] ?? '') ?: null,
                trim($_POST['mention'] ?? '') ?: null,
                !empty($_POST['ai_customized']) ? 1 : 0,
            ]);
            $newId = (int)$db->lastInsertId();
            log_activity($admin['id'], 'generate_attestation', "Génération d'attestation #$newId");
            redirect(APP_URL . '/admin/attestations/certifier.php?id=' . $newId);
        }
    }
}

$students = $db->query("SELECT id, matricule, nom, prenom FROM students ORDER BY nom")->fetchAll();
$templates = $db->query("SELECT * FROM attestation_templates ORDER BY institution_name")->fetchAll();
$selectedTemplateId = (int)($_GET['template_id'] ?? ($templates[0]['id'] ?? 0));

$pageTitle = "Générer une attestation";
$active = 'generer';
include __DIR__ . '/../../includes/templates/head.php';
?>
<body class="bg-paper">
<div class="flex min-h-screen">
  <?php include __DIR__ . '/../../includes/templates/admin_sidebar.php'; ?>
  <div class="flex-1 min-w-0">
    <?php
      $topbarTitle = "Générer une attestation";
      $topbarSubtitle = "Personnalisation automatique par intelligence artificielle";
      $userType = 'admin'; $userId = $admin['id']; $userLabel = $admin['username'];
      include __DIR__ . '/../../includes/templates/topbar.php';
    ?>
    <main class="p-6 md:p-8 max-w-7xl mx-auto">
      <?php if (empty($templates)): ?>
        <div class="glass-card lift p-10 text-center" style="background:#fff">
          <p class="text-muted">Vous devez d'abord créer un modèle d'attestation.</p>
          <a href="<?= APP_URL ?>/admin/attestations/templates.php" class="btn-gold mt-4 inline-flex">Créer un modèle</a>
        </div>
      <?php else: ?>
      <div class="grid lg:grid-cols-2 gap-8">
        <!-- FORMULAIRE -->
        <div class="glass-card lift p-7" style="background:#fff">
          <?php if ($formError): ?><div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-4"><?= e($formError) ?></div><?php endif; ?>
          <form method="post" id="attForm" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="ai_customized" id="aiCustomizedFlag" value="0">

            <div>
              <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Bénéficiaire</label>
              <select name="student_id" id="studentSelect" class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
                <option value="">— Nouveau bénéficiaire (académie privée) —</option>
                <?php foreach ($students as $s): ?>
                  <option value="<?= $s['id'] ?>" data-nom="<?= e($s['nom']) ?>" data-prenom="<?= e($s['prenom']) ?>"><?= e($s['nom'].' '.$s['prenom'].' ('.$s['matricule'].')') ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="newStudentFields" class="grid grid-cols-2 gap-3">
              <input name="new_nom" id="newNom" placeholder="Nom" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
              <input name="new_prenom" id="newPrenom" placeholder="Prénom" class="px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
            </div>

            <div>
              <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Modèle d'attestation</label>
              <select name="template_id" id="templateSelect" required class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
                <?php foreach ($templates as $t): ?>
                  <option value="<?= $t['id'] ?>"
                    data-primary="<?= e($t['theme_color_primary']) ?>" data-secondary="<?= e($t['theme_color_secondary']) ?>"
                    data-accent="<?= e($t['theme_color_accent']) ?>" data-font="<?= e($t['font_family']) ?>"
                    data-institution="<?= e($t['institution_name']) ?>" data-signataire="<?= e($t['signataire_nom']) ?>" data-titre="<?= e($t['signataire_titre']) ?>"
                    <?= $t['id'] == $selectedTemplateId ? 'selected' : '' ?>>
                    <?= e($t['institution_name'] . ' — ' . $t['nom_modele']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Intitulé de la certification</label>
              <input required name="intitule_certification" id="intitule" placeholder="Ex : Développement Web Full-Stack"
                class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Compétences (séparées par virgules)</label>
                <input name="competences" id="competences" placeholder="React, gestion de projet, UX"
                  class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
              </div>
              <div>
                <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Score /20 (optionnel)</label>
                <input type="number" step="0.01" min="0" max="20" name="score_final" id="score" placeholder="16.5"
                  class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Date d'obtention</label>
                <input type="date" name="date_obtention" id="dateObtention" value="<?= date('Y-m-d') ?>"
                  class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
              </div>
              <div>
                <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Mention</label>
                <input name="mention" id="mention" placeholder="Générée par l'IA ou manuelle"
                  class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500">
              </div>
            </div>

            <div>
              <div class="flex items-center justify-between">
                <label class="text-xs font-semibold text-ink-800 uppercase tracking-wide">Description des compétences</label>
                <button type="button" id="aiBtn" class="text-xs font-semibold text-white bg-gradient-to-r from-ink-900 to-ink-700 px-3 py-1.5 rounded-full flex items-center gap-1.5 hover:opacity-90">
                  ✨ Personnaliser avec l'IA
                </button>
              </div>
              <textarea name="description_competences" id="description" rows="4" placeholder="Cliquez sur « Personnaliser avec l'IA » ou rédigez manuellement…"
                class="w-full mt-2 px-4 py-3 rounded-xl border border-ink-900/15 focus:outline-none focus:ring-2 focus:ring-gold-500"></textarea>
            </div>

            <button class="btn-gold w-full justify-center">Générer l'attestation</button>
          </form>
        </div>

        <!-- APERÇU LIVE -->
        <div>
          <p class="text-xs uppercase tracking-wide text-muted mb-3">Aperçu en direct</p>
          <div id="previewFrame" class="cert-frame p-10" style="--cert-secondary:#C9A227; background:linear-gradient(160deg,#fff,#F5E7C444); aspect-ratio:1.414/1;">
            <div class="cert-corner tl" id="c1"></div><div class="cert-corner tr" id="c2"></div>
            <div class="cert-corner bl" id="c3"></div><div class="cert-corner br" id="c4"></div>
            <div class="relative z-10 h-full flex flex-col items-center justify-between text-center">
              <div>
                <p class="font-mono text-[10px] uppercase tracking-widest" id="pInstitution" style="color:#0A1F4499">Institution</p>
                <h1 class="font-display text-3xl mt-3" id="pTitle" style="color:#0A1F44">Attestation</h1>
                <p class="mt-1" id="pIntitule" style="color:#0A1F44CC">Intitulé de la certification</p>
              </div>
              <div class="max-w-md">
                <div class="w-16 h-16 rounded-full mx-auto mb-3" id="pSeal" style="background:radial-gradient(circle at 35% 30%,#E4C766,#0A1F44)"></div>
                <p class="font-display text-2xl" id="pName" style="color:#0A1F44">Nom du bénéficiaire</p>
                <p class="text-sm mt-3 leading-relaxed" id="pDescription" style="color:#0A1F44AA">La description générée apparaîtra ici…</p>
              </div>
              <div class="text-xs" id="pFooter" style="color:#0A1F4499">Signataire</div>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </main>
  </div>
</div>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script>
const studentSelect = document.getElementById('studentSelect');
const newFields = document.getElementById('newStudentFields');
function toggleNewFields() { newFields.style.display = studentSelect.value ? 'none' : 'grid'; }
studentSelect.addEventListener('change', () => { toggleNewFields(); updatePreview(); });
toggleNewFields();

const templateSelect = document.getElementById('templateSelect');
function currentTemplateOption() { return templateSelect.options[templateSelect.selectedIndex]; }

function updatePreview() {
  const opt = currentTemplateOption();
  const primary = opt.dataset.primary, secondary = opt.dataset.secondary, accent = opt.dataset.accent, font = opt.dataset.font;
  document.getElementById('previewFrame').style.setProperty('--cert-secondary', secondary);
  document.getElementById('previewFrame').style.background = `linear-gradient(160deg,#fff,${accent}44)`;
  ['c1','c2','c3','c4'].forEach(id => document.getElementById(id).style.borderColor = secondary);
  document.getElementById('pInstitution').textContent = opt.dataset.institution;
  document.getElementById('pInstitution').style.color = primary + '99';
  document.getElementById('pTitle').style.color = primary;
  document.getElementById('pTitle').style.fontFamily = `'${font}',serif`;
  document.getElementById('pIntitule').textContent = document.getElementById('intitule').value || 'Intitulé de la certification';
  document.getElementById('pIntitule').style.color = primary + 'CC';
  document.getElementById('pSeal').style.background = `radial-gradient(circle at 35% 30%,${secondary},${primary})`;
  document.getElementById('pName').style.color = primary;

  const sOpt = studentSelect.options[studentSelect.selectedIndex];
  let name = 'Nom du bénéficiaire';
  if (studentSelect.value) name = (sOpt.dataset.nom + ' ' + sOpt.dataset.prenom).trim();
  else if (document.getElementById('newNom').value) name = (document.getElementById('newNom').value + ' ' + document.getElementById('newPrenom').value).trim();
  document.getElementById('pName').textContent = name;

  document.getElementById('pDescription').textContent = document.getElementById('description').value || 'La description générée apparaîtra ici…';
  document.getElementById('pDescription').style.color = primary + 'AA';
  document.getElementById('pFooter').textContent = opt.dataset.signataire ? (opt.dataset.signataire + ' — ' + opt.dataset.titre) : '';
  document.getElementById('pFooter').style.color = primary + '99';
}
['intitule','description','newNom','newPrenom'].forEach(id => document.getElementById(id).addEventListener('input', updatePreview));
templateSelect.addEventListener('change', updatePreview);
updatePreview();

document.getElementById('aiBtn').addEventListener('click', async () => {
  const btn = document.getElementById('aiBtn');
  btn.disabled = true; btn.textContent = '✨ Génération en cours…';
  const opt = currentTemplateOption();
  const sOpt = studentSelect.options[studentSelect.selectedIndex];
  const prenom = studentSelect.value ? sOpt.dataset.prenom : document.getElementById('newPrenom').value;
  const nom = studentSelect.value ? sOpt.dataset.nom : document.getElementById('newNom').value;

  try {
    const res = await avadelPostJSON(window.AVADEL_BASE_URL + '/api/ai-personalize.php', {
      prenom, nom,
      intitule: document.getElementById('intitule').value,
      institution: opt.dataset.institution,
      score: document.getElementById('score').value,
      competences: document.getElementById('competences').value,
    });
    if (res.ok) {
      document.getElementById('description').value = res.description;
      document.getElementById('mention').value = res.mention;
      document.getElementById('aiCustomizedFlag').value = '1';
      updatePreview();
      avadelToast('Texte généré par l\'IA ✨', 'success');
    } else {
      avadelToast(res.error || 'Erreur IA', 'error');
    }
  } catch (e) { avadelToast('Erreur réseau.', 'error'); }
  btn.disabled = false; btn.textContent = '✨ Personnaliser avec l\'IA';
});
</script>
</body>
</html>

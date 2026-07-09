<footer class="bg-ink-900 text-white/70 pt-16 pb-8 border-t border-white/10">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10">
    <div class="md:col-span-2">
      <div class="flex items-center gap-3 mb-4">
        <img src="<?= APP_URL ?>/assets/img/logo.jpg" class="w-10 h-10 rounded-full ring-2 ring-gold-500/50 object-cover" alt="Avadel">
        <span class="font-display text-xl text-white">Avadel</span>
      </div>
      <p class="text-sm max-w-sm leading-relaxed">La confiance, certifiée. Avadel apporte aux diplômes délivrés par les établissements d'enseignement une preuve d'authenticité infalsifiable, et aux académies privées des attestations personnalisées par l'intelligence artificielle — le tout vérifiable en quelques secondes, partout dans le monde.</p>
      <div class="ledger-strip mt-6 max-w-sm">
        <div class="ledger-track">
          <div class="ledger-block">Bloc #18450231</div>
          <div class="ledger-block">✓ Diplôme certifié</div>
          <div class="ledger-block">Bloc #18450232</div>
          <div class="ledger-block">✓ Attestation IA</div>
          <div class="ledger-block">Bloc #18450233</div>
        </div>
      </div>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-4 text-sm tracking-wide uppercase">Plateforme</h4>
      <ul class="space-y-2.5 text-sm">
        <li><a href="<?= APP_URL ?>/public/index.php#diplomes" class="hover:text-gold-300">Certification de diplômes</a></li>
        <li><a href="<?= APP_URL ?>/public/index.php#attestations" class="hover:text-gold-300">Attestations personnalisées IA</a></li>
        <li><a href="<?= APP_URL ?>/public/verify.php" class="hover:text-gold-300">Vérifier un certificat</a></li>
        <li><a href="<?= APP_URL ?>/public/login-admin.php" class="hover:text-gold-300">Espace administration</a></li>
      </ul>
    </div>
    <div>
      <h4 class="text-white font-semibold mb-4 text-sm tracking-wide uppercase">Établissement</h4>
      <ul class="space-y-2.5 text-sm">
        <li><a href="<?= APP_URL ?>/public/login-etudiant.php" class="hover:text-gold-300">Espace étudiant</a></li>
        <li><a href="mailto:contact@avadel.app" class="hover:text-gold-300">contact@avadel.app</a></li>
        <li><span>Douala, Cameroun</span></li>
      </ul>
    </div>
  </div>
  <div class="max-w-7xl mx-auto px-6 mt-12 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between gap-3 text-xs text-white/40">
    <span>© <?= date('Y') ?> Avadel. Tous droits réservés.</span>
    <span>Les diplômes affichés restent la propriété exclusive des établissements qui les délivrent — Avadel n'émet que la certification.</span>
  </div>
</footer>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>

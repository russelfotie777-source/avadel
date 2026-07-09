<nav class="fixed top-0 inset-x-0 z-50 backdrop-blur-md bg-ink-900/80 border-b border-white/10">
  <div class="glow-line absolute bottom-[-1px] inset-x-0"></div>
  <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-[72px]">
    <a href="<?= APP_URL ?>/public/index.php" class="flex items-center gap-3">
      <img src="<?= APP_URL ?>/assets/img/logo.jpg" alt="Avadel" class="w-10 h-10 rounded-full ring-2 ring-gold-500/60 object-cover">
      <span class="font-display text-xl font-semibold text-white tracking-tight">Avadel</span>
    </a>
    <div class="hidden md:flex items-center gap-8 text-sm font-medium text-white/75">
      <a href="<?= APP_URL ?>/public/index.php#diplomes" class="hover:text-gold-300 transition">Diplômes</a>
      <a href="<?= APP_URL ?>/public/index.php#attestations" class="hover:text-gold-300 transition">Attestations</a>
      <a href="<?= APP_URL ?>/public/index.php#comment" class="hover:text-gold-300 transition">Comment ça marche</a>
      <a href="<?= APP_URL ?>/public/verify.php" class="hover:text-gold-300 transition">Vérifier un certificat</a>
    </div>
    <div class="hidden md:flex items-center gap-3">
      <a href="<?= APP_URL ?>/public/login-etudiant.php" class="btn-outline-light text-sm !py-2.5 !px-5">Espace étudiant</a>
      <a href="<?= APP_URL ?>/public/login-admin.php" class="btn-gold text-sm !py-2.5 !px-5">Espace administration</a>
    </div>
    <button id="mobileMenuBtn" class="md:hidden text-white p-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </div>
  <div id="mobileMenu" class="hidden md:hidden bg-ink-900 border-t border-white/10 px-6 py-5 flex flex-col gap-4 text-white/85">
    <a href="<?= APP_URL ?>/public/index.php#diplomes">Diplômes</a>
    <a href="<?= APP_URL ?>/public/index.php#attestations">Attestations</a>
    <a href="<?= APP_URL ?>/public/verify.php">Vérifier un certificat</a>
    <hr class="border-white/10">
    <a href="<?= APP_URL ?>/public/login-etudiant.php" class="btn-outline-light justify-center">Espace étudiant</a>
    <a href="<?= APP_URL ?>/public/login-admin.php" class="btn-gold justify-center">Espace administration</a>
  </div>
</nav>

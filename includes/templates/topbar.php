<?php

$db = getDB();
$stmt = $db->prepare("SELECT * FROM pwa_notifications WHERE user_id = ? AND user_type = ? ORDER BY created_at DESC LIMIT 8");
$stmt->execute([$userId, $userType]);
$notifs = $stmt->fetchAll();
$unread = 0;
foreach ($notifs as $n) if (!$n['is_read']) $unread++;
?>
<header class="sticky top-0 z-30 bg-paper/90 backdrop-blur border-b border-ink-900/10">
  <div class="flex items-center justify-between px-6 py-4">
    <div class="flex items-center gap-3">
      <button id="sidebarToggle" class="lg:hidden p-2 -ml-2 text-ink-900">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div>
        <h1 class="font-display text-xl md:text-2xl font-semibold text-ink-900"><?= e($topbarTitle ?? '') ?></h1>
        <?php if (!empty($topbarSubtitle)): ?><p class="text-xs md:text-sm text-muted mt-0.5"><?= e($topbarSubtitle) ?></p><?php endif; ?>
      </div>
    </div>

    <div class="flex items-center gap-3">
      <div class="relative">
        <button data-dropdown-toggle="notifPanel" class="relative p-2.5 rounded-full hover:bg-ink-900/5 transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-ink-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
          <?php if ($unread > 0): ?>
          <span class="absolute top-1 right-1 w-[18px] h-[18px] min-w-[18px] px-1 bg-red-500 text-white text-[10px] rounded-full flex items-center justify-center"><?= $unread ?></span>
          <?php endif; ?>
        </button>
        <div id="notifPanel" data-dropdown-panel class="hidden absolute right-0 mt-2 w-80 glass-card lift p-2 max-h-96 overflow-y-auto" style="background:#fff">
          <p class="px-3 py-2 text-xs font-semibold uppercase tracking-wide text-muted">Notifications</p>
          <?php if (empty($notifs)): ?>
            <p class="px-3 py-6 text-sm text-center text-muted">Aucune notification pour le moment.</p>
          <?php else: foreach ($notifs as $n): ?>
            <div class="px-3 py-2.5 rounded-xl <?= $n['is_read'] ? '' : 'bg-gold-100/40' ?> hover:bg-paper-dim transition">
              <p class="text-sm font-medium text-ink-900"><?= e($n['title']) ?></p>
              <p class="text-xs text-muted mt-0.5"><?= e($n['message']) ?></p>
              <p class="text-[10px] text-muted/70 mt-1"><?= time_ago($n['created_at']) ?></p>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
      <div class="hidden sm:flex items-center gap-3 pl-3 border-l border-ink-900/10">
        <div class="w-9 h-9 rounded-full bg-ink-900 text-gold-300 flex items-center justify-center font-display text-sm">
          <?= e(mb_strtoupper(mb_substr($userLabel ?? 'A', 0, 1))) ?>
        </div>
        <span class="text-sm font-medium text-ink-900"><?= e($userLabel ?? '') ?></span>
      </div>
    </div>
  </div>
</header>

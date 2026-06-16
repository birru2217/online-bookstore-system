</main>
<footer class="site-footer" style="padding: 4rem 1.5rem 2rem; text-align: left;">
  <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 3rem;">
    
    <div>
      <a href="<?= e(SITE_URL) ?>/index.php" style="display:flex;align-items:center;gap:8px;font-family:var(--font-serif);font-weight:700;font-size:1.5rem;color:var(--primary);margin-bottom:1rem;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
        </svg>
        <?= e(SITE_NAME) ?>
      </a>
      <p style="color: var(--muted); font-size: 0.95rem;"><?= e(__('footer_about_desc')) ?></p>
    </div>

    <div>
      <h4 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin-bottom: 1.25rem;"><?= e(__('footer_quick_links')) ?></h4>
      <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem;">
        <li><a href="<?= e(SITE_URL) ?>/catalog.php" style="color: var(--muted);"><?= e(__('catalog')) ?></a></li>
        <li><a href="<?= e(SITE_URL) ?>/how_it_works.php" style="color: var(--muted);"><?= e(__('how_it_works')) ?></a></li>
      </ul>
    </div>

    <div>
      <h4 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin-bottom: 1.25rem;"><?= e(__('footer_legal')) ?></h4>
      <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.75rem;">
        <li><a href="<?= e(SITE_URL) ?>/privacy_policy.php" style="color: var(--muted);"><?= e(__('footer_privacy')) ?></a></li>
      </ul>
    </div>

    <div>
      <h4 style="font-size: 1.05rem; font-weight: 600; color: var(--ink); margin-bottom: 1.25rem;"><?= e(__('footer_socials')) ?></h4>
      <div style="display: flex; gap: 1rem;">
        <a href="#" style="color: var(--muted);" title="Twitter">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
        </a>
        <a href="#" style="color: var(--muted);" title="Instagram">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
        </a>
        <a href="#" style="color: var(--muted);" title="Facebook">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
        </a>
      </div>
    </div>
  </div>
  
  <div class="container" style="margin-top: 4rem; padding-top: 1.5rem; border-top: 1px solid var(--border); text-align: center; color: var(--muted); font-size: 0.9rem;">
    &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. <?= e(__('academic_project')) ?>
  </div>
</footer>
<script src="<?= e(SITE_URL) ?>/assets/js/main.js"></script>
</body>
</html>

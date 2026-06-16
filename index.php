<?php
/** Homepage — hero + popular + personalised recommendations. */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/recommendations.php';
$pageTitle = SITE_NAME . ' — Books for every curious mind';

$popular = get_popular_books($mysqli, 8);
$recs    = get_recommendations($mysqli, 8);
$rv      = get_recently_viewed($mysqli, 6);

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1><?= e(__('hero_title')) ?></h1>
  <p><?= e(__('hero_subtitle')) ?></p>
  <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
    <a href="catalog.php" class="btn"><?= e(__('explore_catalog')) ?></a>
    <a href="how_it_works.php" class="btn btn-secondary" style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: inherit;"><?= e(__('how_it_works')) ?></a>
  </div>
</section>

<section class="features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
  <div style="text-align: center; padding: 1.5rem; background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border);">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem;"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
    <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;"><?= e(__('feature_1_title')) ?></h3>
    <p style="margin: 0; color: var(--muted); font-size: 0.95rem;"><?= e(__('feature_1_desc')) ?></p>
  </div>
  <div style="text-align: center; padding: 1.5rem; background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border);">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
    <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;"><?= e(__('feature_2_title')) ?></h3>
    <p style="margin: 0; color: var(--muted); font-size: 0.95rem;"><?= e(__('feature_2_desc')) ?></p>
  </div>
  <div style="text-align: center; padding: 1.5rem; background: var(--surface); border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border);">
    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
    <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;"><?= e(__('feature_3_title')) ?></h3>
    <p style="margin: 0; color: var(--muted); font-size: 0.95rem;"><?= e(__('feature_3_desc')) ?></p>
  </div>
</section>

<?php if ($recs): ?>
  <div class="section-title"><h2><?= e(__('rec_for_you')) ?></h2><a href="catalog.php"><?= e(__('browse_all')) ?></a></div>
  <div class="grid">
    <?php foreach ($recs as $b) include __DIR__ . '/includes/_book_card.php'; ?>
  </div>
<?php endif; ?>

<?php if ($rv): ?>
  <div class="section-title"><h2><?= e(__('recently_viewed')) ?></h2></div>
  <div class="grid">
    <?php foreach ($rv as $b) include __DIR__ . '/includes/_book_card.php'; ?>
  </div>
<?php endif; ?>

<div class="section-title"><h2><?= e(__('popular_this_week')) ?></h2><a href="catalog.php"><?= e(__('see_all')) ?></a></div>
<div class="grid">
  <?php foreach ($popular as $b) include __DIR__ . '/includes/_book_card.php'; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

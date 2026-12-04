<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('مجالات العمل القانوني | الميزان', 'Practice Areas | Al-Mizan Legal');
$practices = $pdo->query("SELECT * FROM practice_areas ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الخدمات القانونية المتكاملة', 'FULL-SCOPE LEGAL PRACTICE') ?></span>
        <h1><?= t('مجالات القانون وصياغة العقود والتقاضي', 'Legal Practice Areas & Advisory') ?> (<?= count($practices) ?>)</h1>
      </div>
      <a href="consultation.php" class="btn btn-primary"><?= t('حجز استشارة قانونية', 'Book Legal Advisory') ?></a>
    </div>

    <div style="display:flex; flex-direction:column; gap:2rem;">
      <?php foreach ($practices as $pr):
        $pName = $LANG === 'en' ? $pr['name_en'] : $pr['name_ar'];
        $pSum  = $LANG === 'en' ? $pr['summary_en'] : $pr['summary_ar'];
        $pSrv  = $LANG === 'en' ? $pr['services_en'] : $pr['services_ar'];
        $pStd  = $LANG === 'en' ? $pr['standard_en'] : $pr['standard_ar'];
      ?>
        <article class="wide-feature-card" id="area-<?= (int)$pr['id'] ?>">
          <div class="wide-feature-img">
            <img src="<?= htmlspecialchars($pr['image_url']) ?>" alt="<?= htmlspecialchars($pName) ?>" />
          </div>
          <div class="wide-feature-body">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.5rem;">
              <span class="cat-pill static"><?= htmlspecialchars($pr['category']) ?></span>
              <small class="std-label"><?= htmlspecialchars($pStd) ?></small>
            </div>
            <h2><?= htmlspecialchars($pName) ?></h2>
            <p style="font-size:1rem; line-height:1.75;"><?= htmlspecialchars($pSum) ?></p>
            <div class="scope-box">
              <strong><?= t('أبرز الخدمات والإجراءات:', 'Key Legal Services:') ?></strong>
              <p style="margin:0.35rem 0 0; color:var(--text-primary); font-weight:500;"><?= htmlspecialchars($pSrv) ?></p>
            </div>
            <div style="margin-top:1.25rem;">
              <a href="consultation.php?practice=<?= urlencode($pName) ?>" class="btn btn-primary">
                <?= t('طلب استشارة في هذا المجال', 'Request Consultation in This Area') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

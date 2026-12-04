<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('دليل النصائح القانونية | الميزان', 'Practical Legal Advice Guides | Al-Mizan Legal');
$guides = $pdo->query("SELECT * FROM legal_guides ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('التثقيف والوقاية القانونية', 'PRACTICAL LEGAL GUIDES') ?></span>
        <h1><?= t('موسوعة النصائح القانونية لحماية الحقوق والعقود', 'Comprehensive Legal Tips & Advisory Guides') ?></h1>
      </div>
      <a href="consultation.php" class="btn btn-primary"><?= t('اطلب استشارة مخصصة', 'Book Custom Consultation') ?></a>
    </div>

    <div style="display:flex; flex-direction:column; gap:2.25rem;">
      <?php foreach ($guides as $gd):
        $gTitle = $LANG === 'en' ? $gd['title_en'] : $gd['title_ar'];
        $gCat   = $LANG === 'en' ? $gd['category_en'] : $gd['category_ar'];
        $gEx    = $LANG === 'en' ? $gd['excerpt_en'] : $gd['excerpt_ar'];
        $gTips  = $LANG === 'en' ? $gd['tips_en'] : $gd['tips_ar'];
      ?>
        <article class="wide-feature-card" id="guide-<?= (int)$gd['id'] ?>">
          <div class="wide-feature-img">
            <img src="<?= htmlspecialchars($gd['image_url']) ?>" alt="<?= htmlspecialchars($gTitle) ?>" />
          </div>
          <div class="wide-feature-body">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.5rem;">
              <span class="cat-pill static"><?= htmlspecialchars($gCat) ?></span>
              <small class="std-label"><?= htmlspecialchars($gd['author_name']) ?> • <?= (int)$gd['read_minutes'] ?> <?= t('دقائق قراءة', 'min read') ?></small>
            </div>
            <h2><?= htmlspecialchars($gTitle) ?></h2>
            <p style="font-size:1rem;"><?= htmlspecialchars($gEx) ?></p>
            <div class="scope-box" style="background:var(--bg-soft-tint); border-color:#99f6e4;">
              <strong style="color:var(--accent-teal); display:block; margin-bottom:0.5rem;">
                <?= t('أهم النصائح القانونية خطوة بخطوة:', 'Actionable Legal Checklist:') ?>
              </strong>
              <div style="line-height:1.85; color:var(--text-primary);"><?= nl2br(htmlspecialchars($gTips)) ?></div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

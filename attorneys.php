<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('المستشارون والمحامون | الميزان', 'Attorneys & Legal Counsel | Al-Mizan Legal');
$attorneys = $pdo->query("SELECT * FROM attorneys ORDER BY experience_years DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الكادر القانوني المتخصص', 'QUALIFIED LEGAL TEAM') ?></span>
        <h1><?= t('المستشارون القانونيون والمحامون', 'Senior Counsel & Attorneys') ?> (<?= count($attorneys) ?>)</h1>
      </div>
    </div>

    <div class="grid-3">
      <?php foreach ($attorneys as $at):
        $atName = $LANG === 'en' ? $at['name_en'] : $at['name_ar'];
        $atRole = $LANG === 'en' ? $at['role_en'] : $at['role_ar'];
        $atCred = $LANG === 'en' ? $at['credentials_en'] : $at['credentials_ar'];
        $atBio  = $LANG === 'en' ? $at['bio_en'] : $at['bio_ar'];
      ?>
        <article class="attorney-card">
          <div class="at-photo-box" style="height:290px;">
            <img src="<?= htmlspecialchars($at['avatar_url']) ?>" alt="<?= htmlspecialchars($atName) ?>" />
          </div>
          <div class="at-body">
            <div class="at-meta-line">
              <span>★ <?= number_format((float)$at['rating'], 1) ?></span>
              <span><?= (int)$at['experience_years'] ?> <?= t('سنة خبرة', 'Yrs Exp') ?> • +<?= (int)$at['cases_resolved'] ?> <?= t('ملف', 'Matters') ?></span>
            </div>
            <h3><?= htmlspecialchars($atName) ?></h3>
            <strong class="at-role"><?= htmlspecialchars($atRole) ?></strong>
            <small class="at-cred"><?= htmlspecialchars($atCred) ?></small>
            <p style="font-size:0.88rem; margin-top:0.5rem;"><?= htmlspecialchars($atBio) ?></p>
            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:0.85rem; border-top:1px solid var(--border-light); margin-top:auto;">
              <strong><?= (int)$at['fee_amount'] ?> <?= t('ر.س', 'SAR') ?></strong>
              <a href="consultation.php?attorney=<?= urlencode($atName) ?>" class="btn btn-primary btn-sm">
                <?= t('حجز استشارة', 'Book Consultation') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

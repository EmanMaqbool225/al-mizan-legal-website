


رمز PHP
index
<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('الميزان للمحاماة والاستشارات القانونية | AL-MIZAN', 'Al-Mizan Legal Chambers & Advisory');
$sliderInterval = (int)getSetting($pdo, 'slider_interval_ms', '4500');

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
$practices = $pdo->query("SELECT * FROM practice_areas ORDER BY id ASC LIMIT 6")->fetchAll();
$attorneys = $pdo->query("SELECT * FROM attorneys ORDER BY id ASC LIMIT 4")->fetchAll();
$guides = $pdo->query("SELECT * FROM legal_guides ORDER BY id ASC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<style>
  /* Clean borderless typography directly over hero image with soft edge gradient */
  .legal-hero-section {
    position: relative;
    overflow: hidden;
  }
  .hero-viewport {
    position: relative;
    width: 100%;
    height: 78vh;
    min-height: 560px;
    max-height: 780px;
    background: #0f1c2e;
  }
  .carousel-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.85s ease, visibility 0.85s ease;
    z-index: 1;
  }
  .carousel-slide.active {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto;
    z-index: 3;
  }
  .slide-bg-image {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .legal-scrim {
    position: absolute;
    inset: 0;
    z-index: 2;
    background: linear-gradient(90deg, rgba(15, 28, 46, 0.22) 0%, rgba(15, 28, 46, 0.72) 55%, rgba(15, 28, 46, 0.84) 100%);
  }
  html[dir="ltr"] .legal-scrim {
    background: linear-gradient(270deg, rgba(15, 28, 46, 0.22) 0%, rgba(15, 28, 46, 0.72) 55%, rgba(15, 28, 46, 0.84) 100%);
  }
  .hero-content-layer {
    position: relative;
    z-index: 10;
    height: 100%;
    display: flex;
    align-items: center;
  }
  .hero-copy-box {
    position: relative;
    z-index: 12;
    max-width: 760px;
    background: transparent !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    border: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;
    color: #ffffff;
  }
  .hero-copy-box h1 {
    font-size: clamp(2rem, 4vw, 3.45rem);
    font-weight: 800;
    color: #ffffff !important;
    margin: 0.5rem 0 1rem;
    line-height: 1.24;
    text-shadow: 0 4px 26px rgba(0, 0, 0, 0.65);
  }
  .hero-copy-box p {
    font-size: clamp(1rem, 1.5vw, 1.15rem);
    color: rgba(255, 255, 255, 0.94) !important;
    max-width: 58ch;
    margin-bottom: 2rem;
    line-height: 1.68;
    text-shadow: 0 2px 14px rgba(0, 0, 0, 0.6);
  }
  .hero-line-dots {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 20;
    display: flex;
    gap: 0.45rem;
  }
  .line-dot {
    width: 24px;
    height: 3px;
    border: none;
    border-radius: 2px;
    background: rgba(255, 255, 255, 0.35);
    cursor: pointer;
    transition: all 0.3s;
  }
  .line-dot.active {
    width: 44px;
    background: #e2b857;
  }
  @media (max-width: 768px) {
    .hero-viewport { height: 500px; min-height: 460px; }
  }
</style>

<!-- 1. AUTO-ROTATING LEGAL HERO SHOWCASE (Clean Borderless Typography Over Image) -->
<section class="legal-hero-section" id="intro-slider" data-interval="<?= $sliderInterval ?>">
  <div class="hero-viewport" id="heroCarousel">
    <?php foreach ($slides as $idx => $slide):
      $sTitle = $LANG === 'en' ? $slide['title_en'] : $slide['title_ar'];
      $sSub   = $LANG === 'en' ? $slide['subtitle_en'] : $slide['subtitle_ar'];
      $sBadge = $LANG === 'en' ? $slide['badge_en'] : $slide['badge_ar'];
      $sBtn   = $LANG === 'en' ? $slide['btn_en'] : $slide['btn_ar'];
    ?>
      <div class="carousel-slide <?= $idx === 0 ? 'active' : '' ?>" data-index="<?= $idx ?>">
        <img src="<?= htmlspecialchars($slide['image_path']) ?>" alt="<?= htmlspecialchars($sTitle) ?>" class="slide-bg-image" />
        <div class="legal-scrim"></div>
        <div class="hero-content-layer">
          <div class="container-ultra">
            <div class="hero-copy-box">
              <span class="legal-badge"><?= htmlspecialchars($sBadge) ?></span>
              <h1><?= htmlspecialchars($sTitle) ?></h1>
              <p><?= htmlspecialchars($sSub) ?></p>
              <div class="hero-cta-row">
                <a href="<?= htmlspecialchars($slide['button_link'] ?: 'consultation.php') ?>" class="btn btn-primary btn-lg">
                  <?= htmlspecialchars($sBtn) ?>
                </a>
                <a href="guides.php" class="btn btn-glass btn-lg">
                  <?= t('تصفح النصائح القانونية', 'Read Legal Advice') ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Minimalist Line Indicators Only (Zero Arrows) -->
    <div class="hero-line-dots" id="heroDots">
      <?php foreach ($slides as $idx => $s): ?>
        <button type="button" class="line-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2. INSTITUTIONAL STATS STRIP -->
<section class="metrics-strip">
  <div class="container-ultra">
    <div class="metrics-grid-4">
      <div class="metric-card">
        <strong>3,200+</strong>
        <span><?= t('قضية وعقد واستشارة منجزة بنجاح', 'Advisory Matters, Contracts & Cases Handled') ?></span>
      </div>
      <div class="metric-card">
        <strong>98.4%</strong>
        <span><?= t('نسبة رضا الموكلين والمنشآت', 'Client & Corporate Satisfaction Rate') ?></span>
      </div>
      <div class="metric-card">
        <strong>18+</strong>
        <span><?= t('سنة خبرة في الأنظمة والتحكيم', 'Years of Legal & Arbitration Practice') ?></span>
      </div>
      <div class="metric-card">
        <strong>100%</strong>
        <span><?= t('سرية تامة وحفظ للمستندات', 'Strict Confidentiality & Record Security') ?></span>
      </div>
    </div>
  </div>
</section>

<!-- 3. LEGAL PRACTICE AREAS (6 FEATURED) -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('التخصصات القانونية والنظامية', 'AREAS OF LEGAL PRACTICE') ?></span>
        <h2><?= t('مجالات العمل القانوني وصياغة العقود والتقاضي', 'Comprehensive Legal Practices & Advisory') ?></h2>
      </div>
      <a href="practices.php" class="btn btn-outline"><?= t('عرض جميع المجالات (8)', 'View All 8 Practice Areas') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($practices as $pr):
        $pName = $LANG === 'en' ? $pr['name_en'] : $pr['name_ar'];
        $pSum  = $LANG === 'en' ? $pr['summary_en'] : $pr['summary_ar'];
        $pStd  = $LANG === 'en' ? $pr['standard_en'] : $pr['standard_ar'];
      ?>
        <article class="legal-card">
          <div class="card-img-box">
            <img src="<?= htmlspecialchars($pr['image_url']) ?>" alt="<?= htmlspecialchars($pName) ?>" loading="lazy" />
            <span class="cat-pill"><?= htmlspecialchars($pr['category']) ?></span>
          </div>
          <div class="card-body">
            <small class="std-label"><?= htmlspecialchars($pStd) ?></small>
            <h3><?= htmlspecialchars($pName) ?></h3>
            <p><?= htmlspecialchars($pSum) ?></p>
            <div class="card-footer-row">
              <a href="practices.php#area-<?= (int)$pr['id'] ?>" class="text-link"><?= t('الخدمات المشمولة', 'Scope of Work') ?></a>
              <a href="consultation.php?practice=<?= urlencode($pName) ?>" class="btn btn-primary btn-xs"><?= t('طلب استشارة', 'Consult') ?></a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. SENIOR ATTORNEYS & COUNSEL -->
<section class="section-padded bg-soft-tint">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('فريق المحامين والمستشارين', 'SENIOR LEGAL COUNSEL') ?></span>
        <h2><?= t('نخبة المستشارين القانونيين والمحامين المترافعين', 'Experienced Attorneys & Legal Advisors') ?></h2>
      </div>
      <a href="attorneys.php" class="btn btn-outline"><?= t('دليل المستشارين الكامل', 'View All Attorneys') ?></a>
    </div>

    <div class="attorneys-grid-4">
      <?php foreach ($attorneys as $at):
        $atName = $LANG === 'en' ? $at['name_en'] : $at['name_ar'];
        $atRole = $LANG === 'en' ? $at['role_en'] : $at['role_ar'];
        $atCred = $LANG === 'en' ? $at['credentials_en'] : $at['credentials_ar'];
      ?>
        <article class="attorney-card">
          <div class="at-photo-box">
            <img src="<?= htmlspecialchars($at['avatar_url']) ?>" alt="<?= htmlspecialchars($atName) ?>" loading="lazy" />
          </div>
          <div class="at-body">
            <div class="at-meta-line">
              <span>★ <?= number_format((float)$at['rating'], 1) ?></span>
              <span><?= (int)$at['experience_years'] ?> <?= t('سنة خبرة', 'Yrs Exp') ?></span>
            </div>
            <h3><?= htmlspecialchars($atName) ?></h3>
            <strong class="at-role"><?= htmlspecialchars($atRole) ?></strong>
            <small class="at-cred"><?= htmlspecialchars($atCred) ?></small>
            <a href="consultation.php?attorney=<?= urlencode($atName) ?>" class="btn btn-primary btn-block btn-sm" style="margin-top:auto;">
              <?= t('حجز موعد مع المستشار', 'Book With Counsel') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. PRACTICAL LEGAL ADVICE & GUIDES -->
<section class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('إرشادات وقائية وعملية', 'PRACTICAL LEGAL ADVICE') ?></span>
        <h2><?= t('نصائح قانونية مهمة لحفظ الحقوق قبل التوقيع والتقاضي', 'Key Legal Advice Before Signing & Disputing') ?></h2>
      </div>
      <a href="guides.php" class="btn btn-primary"><?= t('اقرأ جميع النصائح القانونية', 'Read All Legal Guides') ?></a>
    </div>

    <div class="grid-3">
      <?php foreach ($guides as $gd):
        $gTitle = $LANG === 'en' ? $gd['title_en'] : $gd['title_ar'];
        $gCat   = $LANG === 'en' ? $gd['category_en'] : $gd['category_ar'];
        $gEx    = $LANG === 'en' ? $gd['excerpt_en'] : $gd['excerpt_ar'];
      ?>
        <article class="legal-card">
          <div class="card-img-box">
            <img src="<?= htmlspecialchars($gd['image_url']) ?>" alt="<?= htmlspecialchars($gTitle) ?>" loading="lazy" />
            <span class="cat-pill"><?= htmlspecialchars($gCat) ?></span>
          </div>
          <div class="card-body">
            <small class="std-label"><?= htmlspecialchars($gd['author_name']) ?> • <?= (int)$gd['read_minutes'] ?> <?= t('دقائق قراءة', 'min read') ?></small>
            <h3><?= htmlspecialchars($gTitle) ?></h3>
            <p><?= htmlspecialchars($gEx) ?></p>
            <a href="guides.php#guide-<?= (int)$gd['id'] ?>" class="text-link" style="margin-top:auto;">
              <?= t('اقرأ النصائح السبع كاملة', 'Read Full Practical Tips') ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. CONSULTATION CTA BANNER -->
<section class="cta-banner-section">
  <div class="container-ultra">
    <div class="legal-cta-box">
      <div>
        <span class="kicker" style="color:#5eead4;"><?= t('استشارة قانونية موثوقة', 'CONFIDENTIAL LEGAL CONSULTATION') ?></span>
        <h2 style="color:#fff;"><?= t('هل تحتاج إلى مراجعة عقد أو تقييم موقف قانوني؟', 'Need a Contract Review or Legal Assessment?') ?></h2>
        <p style="color:rgba(255,255,255,0.85); margin:0;"><?= t('احجز موعدك الآن وسيتواصل معك المستشار المختص لمناقشة تفاصيل قضيتك بوضوح.', 'Schedule a consultation and speak directly with an experienced attorney.') ?></p>
      </div>
      <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
        <a href="consultation.php" class="btn btn-light btn-lg"><?= t('احجز استشارتك الآن', 'Book Consultation') ?></a>
        <a href="login.php?demo=1" class="btn btn-glass btn-lg"><?= t('بوابة الموكل Demo', 'Demo Client Portal') ?></a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
تمت معالجة وتحليل البيانات في الرمز البرمجي

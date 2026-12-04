<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'Al-Mizan Legal Chambers & Advisory') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <!-- Top Institutional Bar -->
  <div class="top-institutional-bar">
    <div class="container-ultra top-bar-flex">
      <span><?= t('سرية تامة ومهنية عالية • استشارات قانونية وتمثيل نظامي وتحكيمي', 'Strict Attorney-Client Confidentiality • Legal Advisory, Litigation & Arbitration') ?></span>
      <span dir="ltr" style="font-weight:700; color:#5eead4;">Advisory Desk: +966 11 490 7700</span>
    </div>
  </div>

  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <span class="scales-emblem">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-3 7h6l-3-7z"/><path d="M19 7l-3 7h6l-3-7z"/><path d="M8 21h8"/>
          </svg>
        </span>
        <span class="brand-name">
          <strong>الميزان • AL-MIZAN</strong>
          <small><?= t('للمحاماة والاستشارات القانونية', 'Legal Chambers & Advisory') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الرئيسية', 'Home') ?></a>
        <a href="practices.php" class="<?= $currentPage === 'practices.php' ? 'active' : '' ?>"><?= t('مجالات القانون', 'Practice Areas') ?></a>
        <a href="attorneys.php" class="<?= $currentPage === 'attorneys.php' ? 'active' : '' ?>"><?= t('المستشارون والمحامون', 'Attorneys') ?></a>
        <a href="guides.php" class="<?= $currentPage === 'guides.php' ? 'active' : '' ?>"><?= t('النصائح القانونية', 'Legal Advice') ?></a>
        <a href="my-consultations.php" class="<?= $currentPage === 'my-consultations.php' ? 'active' : '' ?>"><?= t('استشاراتي', 'My Cases') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-pill">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="my-consultations.php" class="client-chip">
            <span class="teal-dot"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 16)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline btn-xs"><?= t('خروج', 'Logout') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-teal-soft btn-sm"><?= t('دخول تجريبي Demo', 'Demo Client') ?></a>
        <?php endif; ?>

        <a href="consultation.php" class="btn btn-primary btn-sm"><?= t('احجز استشارة', 'Book Advisory') ?></a>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

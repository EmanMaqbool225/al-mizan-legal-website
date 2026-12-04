<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('حجز استشارة قانونية | الميزان', 'Book Legal Consultation | Al-Mizan Legal');

$practices = $pdo->query("SELECT * FROM practice_areas ORDER BY id ASC")->fetchAll();
$attorneys = $pdo->query("SELECT * FROM attorneys ORDER BY id ASC")->fetchAll();

$prePractice = $_GET['practice'] ?? '';
$preAttorney = $_GET['attorney'] ?? '';
$clName  = $_SESSION['user_name'] ?? '';
$clPhone = $_SESSION['user_phone'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('حجز المواعيد القانونية', 'CONSULTATION SCHEDULING') ?></span>
        <h1><?= t('حجز موعد استشارة أو مراجعة عقد قانوني', 'Schedule a Legal Consultation or Contract Review') ?></h1>
      </div>
    </div>

    <div class="consultation-split-grid">
      <div class="legal-panel">
        <form id="bookConsultationForm">
          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('اسم الموكل الكامل', 'Client Full Name') ?> *</label>
              <input type="text" id="cName" value="<?= htmlspecialchars($clName) ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('رقم الجوال للتواصل', 'Mobile Number') ?> *</label>
              <input type="text" id="cPhone" value="<?= htmlspecialchars($clPhone) ?>" dir="ltr" required placeholder="05XXXXXXXX" />
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('مجال القانون', 'Legal Practice Area') ?></label>
              <select id="cPractice">
                <?php foreach ($practices as $pr):
                  $pn = $LANG === 'en' ? $pr['name_en'] : $pr['name_ar'];
                ?>
                  <option value="<?= htmlspecialchars($pn) ?>" <?= $prePractice === $pn ? 'selected' : '' ?>>
                    <?= htmlspecialchars($pn) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label><?= t('المستشار أو المحامي المختص', 'Assigned Attorney / Counsel') ?></label>
              <select id="cAttorney">
                <?php foreach ($attorneys as $at):
                  $an = $LANG === 'en' ? $at['name_en'] : $at['name_ar'];
                ?>
                  <option value="<?= htmlspecialchars($an) ?>" <?= $preAttorney === $an ? 'selected' : '' ?>>
                    <?= htmlspecialchars($an) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label><?= t('التاريخ المفضل', 'Preferred Date') ?> *</label>
              <input type="date" id="cDate" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required />
            </div>
            <div class="form-group">
              <label><?= t('الوقت المفضل', 'Preferred Time') ?></label>
              <select id="cTime">
                <option value="10:00 AM">10:00 AM</option>
                <option value="11:30 AM" selected>11:30 AM</option>
                <option value="04:00 PM">04:00 PM</option>
                <option value="06:30 PM">06:30 PM</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label><?= t('نوع الطلب القانوني', 'Matter Type') ?></label>
            <select id="cMatterType">
              <option value="استشارة قانونية ومراجعة عقد"><?= t('استشارة قانونية ومراجعة أو صياغة عقد', 'Legal Consultation & Contract Review') ?></option>
              <option value="دراسة نزاع أو دعوى"><?= t('دراسة نزاع أو تمثيل قانوني', 'Dispute Assessment & Representation') ?></option>
              <option value="حوكمة وتأسيس منشأة"><?= t('تأسيس منشأة أو حوكمة شركات', 'Corporate Setup & Governance') ?></option>
            </select>
          </div>

          <div class="form-group">
            <label><?= t('ملخص الموضوع القانوني (اختياري)', 'Brief Summary of Matter (Optional)') ?></label>
            <textarea id="cDetails" rows="3" placeholder="<?= t('اكتبي نبذة موجزة عن موضوع الاستشارة أو العقد...', 'Briefly outline your legal question or contract review scope...') ?>"></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-block btn-lg">
            <?= t('تأكيد حجز الاستشارة القانونية', 'Confirm Legal Consultation') ?>
          </button>
        </form>
      </div>

      <div style="display:flex; flex-direction:column; gap:1.25rem;">
        <div class="legal-panel" style="background:var(--bg-navy); color:#fff;">
          <h3 style="color:#fff;"><?= t('ضمان السرية والموثوقية', 'Confidentiality & Clarity') ?></h3>
          <p style="color:rgba(255,255,255,0.82);"><?= t('تُعامل كافة المعلومات والمستندات التي يشاركها الموكل بسرية مهنية تامة وفق القواعد النظامية.', 'All client disclosures and documents are handled under strict legal confidentiality.') ?></p>
          <p style="color:rgba(255,255,255,0.82); margin:0;"><?= t('نوضح لك الخيارات النظامية والخطوات العملية بلغة واضحة ومباشرة دون تعقيد.', 'We present your legal options and practical next steps in plain, clear language.') ?></p>
        </div>

        <div id="cSuccessCard" class="legal-panel success-panel" hidden>
          <span class="cat-pill static"><?= t('تم تأكيد حجز الاستشارة ✓', 'Consultation Scheduled ✓') ?></span>
          <h3 style="margin-top:0.75rem;"><?= t('رقم مرجع الاستشارة:', 'Case Reference:') ?> <span id="cRefCode" dir="ltr"></span></h3>
          <a href="my-consultations.php" class="btn btn-primary btn-block" style="margin-top:0.85rem;">
            <?= t('عرض في صفحة استشاراتي', 'View in My Cases') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

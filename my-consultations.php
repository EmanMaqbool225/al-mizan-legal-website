<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('استشاراتي ومواعيدي القانونية | الميزان', 'My Consultations | Al-Mizan Legal');
$list = $pdo->query("SELECT * FROM consultations ORDER BY id DESC LIMIT 20")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="section-padded">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('سجل المواعيد القانونية', 'CLIENT CONSULTATION LOG') ?></span>
        <h1><?= t('استشاراتي وطلباتي القانونية', 'Scheduled Legal Consultations') ?> (<?= count($list) ?>)</h1>
      </div>
      <a href="consultation.php" class="btn btn-primary">+ <?= t('حجز استشارة جديدة', 'New Consultation') ?></a>
    </div>

    <div class="legal-panel">
      <div class="table-responsive">
        <table class="legal-table">
          <thead>
            <tr>
              <th><?= t('رقم المرجع', 'Ref #') ?></th>
              <th><?= t('الموكل', 'Client') ?></th>
              <th><?= t('المجال القانوني', 'Practice Area') ?></th>
              <th><?= t('المستشار', 'Attorney') ?></th>
              <th><?= t('الموعد', 'Schedule') ?></th>
              <th><?= t('الحالة', 'Status') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($list as $item): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($item['case_ref']) ?></strong></td>
                <td><?= htmlspecialchars($item['client_name']) ?></td>
                <td><?= htmlspecialchars($item['practice_name']) ?></td>
                <td><strong><?= htmlspecialchars($item['attorney_name']) ?></strong></td>
                <td><?= htmlspecialchars($item['preferred_date']) ?> (<?= htmlspecialchars($item['preferred_time']) ?>)</td>
                <td><span class="status-badge"><?= strtoupper(htmlspecialchars($item['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

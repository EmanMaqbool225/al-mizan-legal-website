  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong style="font-size:1.45rem; color:#fff;">الميزان • AL-MIZAN LEGAL</strong>
        <p><?= t('مكتب قانوني متكامل يجمع بين الدقة النظامية، صياغة العقود المحكمة، المرافعة والتحكيم، والنصائح الوقائية لحماية حقوق الأفراد والمنشآت.', 'Full-service legal chambers delivering corporate governance, contract drafting, litigation advocacy, and practical legal guidance.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('الخدمات القانونية', 'Legal Practices') ?></h4>
          <a href="practices.php"><?= t('مجالات القانون والعقود (8)', 'Practice Areas & Contracts') ?></a>
          <a href="attorneys.php"><?= t('المستشارون والمحامون', 'Senior Attorneys & Counsel') ?></a>
          <a href="guides.php"><?= t('دليل النصائح القانونية', 'Practical Legal Guides') ?></a>
        </div>
        <div>
          <h4><?= t('الموكلون والمواعيد', 'Client Services') ?></h4>
          <a href="consultation.php"><?= t('حجز موعد استشارة قانونية', 'Schedule a Consultation') ?></a>
          <a href="my-consultations.php"><?= t('متابعة طلباتي واستشاراتي', 'Track My Consultations') ?></a>
          <a href="login.php?demo=1"><?= t('تجربة فورية بحساب موكل Demo', 'One-Click Demo Client') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 Al-Mizan Legal Chambers &amp; Advisory. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>

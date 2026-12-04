<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'ar';
$DIR  = $LANG === 'en' ? 'ltr' : 'rtl';

function t(string $ar, string $en): string {
    global $LANG;
    return $LANG === 'en' ? $en : $ar;
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '';
$DB_NAME = 'eman-pro_legal_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            phone VARCHAR(60) DEFAULT '',
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            subtitle_ar TEXT,
            subtitle_en TEXT,
            badge_ar VARCHAR(120) DEFAULT 'استشارات وتمثيل قانوني موثوق',
            badge_en VARCHAR(120) DEFAULT 'TRUSTED LEGAL COUNSEL & LITIGATION',
            btn_ar VARCHAR(100) DEFAULT 'احجز استشارة قانونية',
            btn_en VARCHAR(100) DEFAULT 'Book Legal Consultation',
            button_link VARCHAR(255) DEFAULT 'consultation.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS practice_areas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            area_code VARCHAR(30) NOT NULL UNIQUE,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            category VARCHAR(80) NOT NULL,
            services_ar TEXT,
            services_en TEXT,
            summary_ar TEXT,
            summary_en TEXT,
            standard_ar VARCHAR(200),
            standard_en VARCHAR(200),
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS attorneys (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name_ar VARCHAR(150) NOT NULL,
            name_en VARCHAR(150) NOT NULL,
            role_ar VARCHAR(180) NOT NULL,
            role_en VARCHAR(180) NOT NULL,
            credentials_ar VARCHAR(200) NOT NULL,
            credentials_en VARCHAR(200) NOT NULL,
            experience_years INT DEFAULT 14,
            cases_resolved INT DEFAULT 420,
            rating DECIMAL(2,1) DEFAULT 4.9,
            fee_amount INT DEFAULT 450,
            avatar_url VARCHAR(255) NOT NULL,
            bio_ar TEXT,
            bio_en TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS legal_guides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            slug VARCHAR(80) NOT NULL UNIQUE,
            category_ar VARCHAR(100) NOT NULL,
            category_en VARCHAR(100) NOT NULL,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            read_minutes INT DEFAULT 6,
            author_name VARCHAR(150) NOT NULL,
            excerpt_ar TEXT,
            excerpt_en TEXT,
            tips_ar TEXT,
            tips_en TEXT,
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS consultations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            case_ref VARCHAR(30) NOT NULL UNIQUE,
            user_id INT NULL,
            client_name VARCHAR(150) NOT NULL,
            client_phone VARCHAR(60) NOT NULL,
            practice_name VARCHAR(180) NOT NULL,
            attorney_name VARCHAR(180) NOT NULL,
            preferred_date DATE NOT NULL,
            preferred_time VARCHAR(40) NOT NULL,
            matter_type VARCHAR(80) DEFAULT 'Legal Advisory',
            details TEXT,
            status ENUM('scheduled', 'in_review', 'completed', 'cancelled') DEFAULT 'scheduled',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Managing Partner']);
    }

    // Demo Client Account (client@almizan-law.org / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['client@almizan-law.org']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash) VALUES (?, ?, ?, ?)")
            ->execute(['مها الحربي — Maha Al-Harbi', 'client@almizan-law.org', '+966 54 720 1980', password_hash('demo1234', PASSWORD_DEFAULT)]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 10 Auto-Rotating High-Resolution Legal, Courtroom & Advisory Hero Slides (Zero arrows, clean indicators)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title_ar, title_en, subtitle_ar, subtitle_en, badge_ar, badge_en, btn_ar, btn_en, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                'حماية حقوقك ومصالحك بخبرة قانونية رصينة وموثوقة',
                'Protecting Your Rights & Interests with Rigorous Legal Counsel',
                'نقدم استشارات قانونية دقيقة، صياغة العقود التجارية والمدنية، والتمثيل القانوني أمام الجهات القضائية والتحكيمية.',
                'Delivering clear strategic counsel, precision contract drafting, and representation before courts and arbitration panels.',
                'مكتب الميزان للمحاماة والاستشارات', 'AL-MIZAN LEGAL CHAMBERS',
                'احجز استشارة قانونية', 'Book Legal Consultation',
                'consultation.php',
                'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1800&q=85',
                1
            ],
            [
                'قانون الشركات والحوكمة والاندماج والاستثمار التجاري',
                'Corporate Law, Governance & Commercial Transactions',
                'تأسيس الشركات، صياغة اتفاقيات الشركاء، هيكلة الصفقات، وضمان الامتثال للأنظمة التجارية وحماية رأس المال.',
                'Entity structuring, shareholder agreements, commercial negotiation, and regulatory compliance for businesses.',
                'القانون التجاري والشركات', 'CORPORATE & COMMERCIAL LAW',
                'استعرض مجالات القانون', 'Explore Practice Areas',
                'practices.php',
                'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1800&q=85',
                2
            ],
            [
                'موسوعة النصائح القانونية وحماية الحقوق قبل توقيع العقود',
                'Practical Legal Advice Before Signing Contracts & Agreements',
                'إرشادات واضحة لتجنب البنود المجحفة، فهم الالتزامات والشرط الجزائي، وحفظ الأدلة والمستندات القانونية.',
                'Actionable guidance on reviewing clauses, liability caps, dispute resolution, and safeguarding written evidence.',
                'التوعية القانونية والنصائح', 'LEGAL GUIDES & BEST PRACTICES',
                'اقرأ النصائح القانونية', 'Read Legal Guides',
                'guides.php',
                'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1800&q=85',
                3
            ],
            [
                'التقاضي والمرافعات والتحكيم التجاري الدولي والمحلي',
                'Civil Litigation, Commercial Disputes & Arbitration',
                'إعداد المذكرات القانونية المحكمة والدفاع عن حقوق الموكلين في النزاعات العقارية والتجارية والعمالية.',
                'Strategic litigation and arbitration advocacy across commercial, real estate, and employment disputes.',
                'إدارة النزاعات والتحكيم', 'LITIGATION & ARBITRATION',
                'تعرّف على فريق المحامين', 'Meet Our Attorneys',
                'attorneys.php',
                'https://images.unsplash.com/photo-1521791055366-0d553872125f?auto=format&fit=crop&w=1800&q=85',
                4
            ],
            [
                'قانون العمل وحقوق الموظفين وأصحاب العمل',
                'Labor Law, Employment Contracts & Workplace Rights',
                'مراجعة عقود العمل، مكافأة نهاية الخدمة، تسوية النزاعات العمالية، وبناء اللوائح التنظيمية الداخلية للمنشآت.',
                'Drafting compliant employment agreements, severance calculations, and workplace policies for employers and professionals.',
                'قانون العمل والموارد البشرية', 'EMPLOYMENT & LABOR COUNSEL',
                'اقرأ دليل حقوق العمل', 'Read Labor Law Tips',
                'guides.php',
                'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1800&q=85',
                5
            ],
            [
                'العقارات والتطوير العقاري وعقود الإيجار والبيع',
                'Real Estate Law, Property Development & Lease Agreements',
                'فحص الصكوك، صياغة عقود البيع والاستثمار العقاري، وحل الخلافات الإيجارية وفق الأنظمة المعتمدة.',
                'Title due diligence, property development contracts, commercial leases, and real estate dispute resolution.',
                'القانون العقاري', 'REAL ESTATE & PROPERTY LAW',
                'استكشف القسم العقاري', 'Explore Real Estate Law',
                'practices.php',
                'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1800&q=85',
                6
            ],
            [
                'الملكية الفكرية وحماية العلامات التجارية والابتكار',
                'Intellectual Property, Trademarks & Digital Rights',
                'تسجيل وحماية العلامات التجارية، حقوق التأليف والبرمجيات، واتفاقيات السرية وعدم الإفصاح (NDA).',
                'Trademark protection, software and creative copyrights, licensing agreements, and strict NDA enforcement.',
                'الملكية الفكرية والرقمية', 'IP, TRADEMARKS & NDA',
                'احمِ علامتك التجارية', 'Protect Your IP',
                'consultation.php',
                'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1800&q=85',
                7
            ],
            [
                'القانون الرقمي وحماية البيانات والأمن السيبراني',
                'Digital Law, Data Privacy & Regulatory Compliance',
                'صياغة سياسات الخصوصية وشروط الاستخدام للمنصات الرقمية والامتثال لأنظمة حماية البيانات الشخصية.',
                'Privacy governance, platform terms of service, fintech licensing, and data protection compliance.',
                'القانون الرقمي والبيانات', 'DATA PRIVACY & TECH LAW',
                'تصفح الإرشادات القانونية', 'Explore Legal Guides',
                'guides.php',
                'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1800&q=85',
                8
            ],
            [
                'التسوية الودية والصلح القانوني وحفظ العلاقات',
                'Alternative Dispute Resolution & Amicable Settlement',
                'نسعى دائماً لحل النزاعات بأسرع وأقل تكلفة عبر التفاوض المهني والصلح الموثق قبل اللجوء للتقاضي المطول.',
                'Structured negotiation and mediation designed to resolve conflicts efficiently while preserving commercial relationships.',
                'الصلح والتسوية الودية', 'MEDIATION & SETTLEMENT',
                'احجز جلسة استشارية', 'Schedule Advisory',
                'consultation.php',
                'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1800&q=85',
                9
            ],
            [
                'متابعة القضايا والاستشارات بوضوح وشفافية تامة',
                'Transparent Case Tracking & Dedicated Client Portal',
                'اطّلع على مواعيد استشاراتك وحالة ملفك القانوني وتواصل مباشرة مع مستشارك القانوني بكل سرية.',
                'Track scheduled consultations, review case milestones, and manage your legal requests in strict confidence.',
                'سرية تامة واحترافية عالية', 'STRICT CLIENT CONFIDENTIALITY',
                'دخول بوابة الموكل Demo', 'Client Portal Demo',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1800&q=85',
                10
            ]
        ];
        foreach ($slidesSeed as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed 8 Legal Practice Areas
    if ((int)$pdo->query("SELECT COUNT(*) FROM practice_areas")->fetchColumn() === 0) {
        $insP = $pdo->prepare("INSERT INTO practice_areas (area_code, name_ar, name_en, category, services_ar, services_en, summary_ar, summary_en, standard_ar, standard_en, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $practices = [
            [
                'LAW-CORP', 'قانون الشركات والحوكمة التجارية', 'Corporate Law & Commercial Governance', 'Corporate',
                'تأسيس الشركات • عقود التأسيس والملحقات • اتفاقيات المساهمين • حوكمة الشركات • الاندماج والاستحواذ',
                'Company Formation • Articles of Association • Shareholder Agreements • Corporate Governance • M&A',
                'نقدم للمؤسسين والشركات إطاراً قانونياً متيناً يضمن وضوح الأدوار، حماية حصص الشركاء، والامتثال الكامل للأنظمة التجارية.',
                'We provide founders and enterprises with clear governance frameworks, shareholder protection, and full statutory compliance.',
                'صياغة قانونية محكمة ومراجعة شاملة للمخاطر', 'Comprehensive Risk & Clause Due Diligence',
                'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-CNT', 'صياغة ومراجعة العقود والاتفاقيات', 'Contract Drafting & Commercial Negotiation', 'Contracts',
                'عقود التوريد والخدمات • اتفاقيات الوكالات والامتياز التجاري • عقود الشراكة • اتفاقيات السرية (NDA)',
                'Supply & Service Contracts • Franchise & Agency Agreements • Joint Ventures • Non-Disclosure Agreements (NDA)',
                'نحرص على أن يحمي كل بند في العقد حقوقك ويحدد المسؤوليات والالتزامات والمدد الزمنية بدقة تمنع أي غموض مستقبلي.',
                'Every clause is crafted to protect your commercial leverage, define clear deliverables, and eliminate ambiguity.',
                'حماية كاملة من البنود الغامضة والالتزامات المجحفة', 'Clear Remedies, Indemnities & Termination Terms',
                'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-LIT', 'التقاضي والمرافعات والتحكيم', 'Litigation, Advocacy & Arbitration', 'Litigation',
                'الدعاوى التجارية والمدنية • صياغة اللوائح والمذكرات • الترافع أمام المحاكم • التحكيم التجاري',
                'Commercial & Civil Claims • Legal Pleadings & Briefs • Court Representation • Domestic & International Arbitration',
                'نمثل الأفراد والشركات أمام مختلف درجات المحاكم وهيئات التحكيم بإعداد قانوني دقيق واستراتيجية دفاع مدروسة.',
                'Representing individuals and enterprises across courts and arbitration tribunals with thorough legal strategy.',
                'إعداد المذكرات ومتابعة الجلسات باحترافية', 'Evidence-Backed Strategy & Timely Filings',
                'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-LBR', 'قانون العمل والمنازعات العمالية', 'Labor Law & Employment Advisory', 'Labor',
                'صياغة عقود العمل • احتساب نهاية الخدمة • اللوائح الداخلية • تسوية الخلافات العمالية • إنهاء الخدمات النظامي',
                'Employment Contracts • End-of-Service Calculations • HR Compliance Manuals • Dispute Resolution & Termination',
                'نوضح الحقوق والواجبات النظامية لكل من صاحب العمل والعامل بما يضمن بيئة عمل مستقرة ومتوافقة مع نظام العمل.',
                'Clarifying statutory rights and obligations for both employers and employees in full alignment with labor regulations.',
                'توافق كامل مع نظام العمل واللوائح التنفيذية', 'Full Alignment with Statutory Labor Codes',
                'https://images.unsplash.com/photo-1521791055366-0d553872125f?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-RE', 'القانون العقاري والتطوير العقاري', 'Real Estate & Property Law', 'Real Estate',
                'مراجعة صكوك الملكية • عقود البيع والرهن العقاري • عقود الإيجار التجاري والسكني • نزاعات الإخلاء والتعويض',
                'Title Deed Verification • Sale & Mortgage Contracts • Commercial & Residential Leases • Property Disputes',
                'نرافق المستثمرين والملاك والمستأجرين في كافة التعاملات العقارية لضمان سلامة الإجراءات وتوثيق الحقوق.',
                'Guiding property owners, investors, and tenants through secure real estate transactions and dispute resolution.',
                'تحقق نظامي من الملكية والالتزامات التعاقدية', 'Thorough Title & Lease Obligation Review',
                'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-IP', 'الملكية الفكرية وحماية العلامات التجارية', 'Intellectual Property & Trademarks', 'IP & Tech',
                'تسجيل العلامات التجارية • الاعتراض على التعدي • حماية حقوق الملكية • عقود الترخيص ونقل التقنية',
                'Trademark Registration • Infringement Defense • Copyright & Software Protection • IP Licensing Agreements',
                'نحمي هوية مشروعك وعلامتك التجارية وأعمالك الإبداعية من التقليد أو الاستخدام غير المصرح به.',
                'Safeguarding your brand identity, proprietary assets, and creative works against unauthorized use.',
                'توثيق قانوني شامل وحماية استباقية للحقوق', 'Proactive Filing & Infringement Enforcement',
                'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-DIG', 'القانون الرقمي وحماية البيانات', 'Digital Law, Privacy & Compliance', 'IP & Tech',
                'سياسات الخصوصية وشروط الاستخدام • حماية البيانات الشخصية • عقود الخدمات السحابية والتقنية • الامتثال الرقمي',
                'Privacy Policies & Terms of Service • Data Protection Compliance • SaaS & Cloud Agreements • Digital Governance',
                'نساعد الشركات الرقمية والمتاجر الإلكترونية على بناء وثائق قانونية واضحة تحمي المنصة والمستخدمين.',
                'Helping digital platforms and businesses establish clear terms, privacy frameworks, and data compliance.',
                'صياغة عصرية متوافقة مع الأنظمة الرقمية', 'Modern Frameworks for Digital Platforms',
                'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1000&q=85'
            ],
            [
                'LAW-SET', 'الصلح والتسوية الودية للنزاعات', 'Amicable Settlement & Mediation', 'Litigation',
                'إدارة المفاوضات التجارية • صياغة اتفاقيات التسوية والصلح • جدولة المستحقات • إنهاء الخلافات بالتراضي',
                'Commercial Negotiations • Settlement Agreements • Debt Restructuring • Out-of-Court Dispute Resolution',
                'نوفر مساراً عملياً لحسم الخلافات عبر اتفاقيات صلح مكتوبة ومحددة البنود توفر الوقت والجهد وتصون الحقوق.',
                'Providing structured out-of-court settlement agreements that save time and preserve commercial relationships.',
                'حلول سريعة وموثقة تحفظ الوقت والحقوق', 'Efficient, Enforceable Settlement Drafting',
                'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1000&q=85'
            ]
        ];
        foreach ($practices as $pr) {
            $insP->execute($pr);
        }
    }

    // Seed 6 Senior Attorneys & Legal Consultants
    if ((int)$pdo->query("SELECT COUNT(*) FROM attorneys")->fetchColumn() === 0) {
        $insDoc = $pdo->prepare("INSERT INTO attorneys (name_ar, name_en, role_ar, role_en, credentials_ar, credentials_en, experience_years, cases_resolved, rating, fee_amount, avatar_url, bio_ar, bio_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $docs = [
            [
                'المستشار د. عادل الرشيدي', 'Dr. Adel Al-Rashidi',
                'الشريك المؤسس — استشاري القانون التجاري والتحكيم', 'Managing Partner — Commercial Law & Arbitration',
                'دكتوراه في القانون التجاري • محكّم معتمد', 'Ph.D. in Commercial Law • Certified Arbitrator',
                20, 680, 5.0, 500,
                'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=85',
                'خبرة واسعة في صياغة العقود الكبرى، هيكلة الشركات، وتسوية المنازعات التجارية والتحكيم.',
                'Extensive experience in complex commercial agreements, corporate structuring, and arbitration.'
            ],
            [
                'الأستاذة ريم العبدالله', 'Reem Al-Abdullah, Esq.',
                'مستشارة العقود وحوكمة الشركات والملكية الفكرية', 'Senior Counsel — Contracts, Governance & IP',
                'ماجستير القانون الدولي للأعمال • مستشارة قانونية', 'LL.M. in International Business Law • Senior Legal Advisor',
                14, 510, 4.9, 400,
                'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=85',
                'متخصصة في مراجعة العقود، حماية العلامات التجارية، وبناء أنظمة الحوكمة والامتثال للمنشآت.',
                'Specializing in contract review, trademark protection, and corporate governance frameworks.'
            ],
            [
                'الأستاذ ماجد القحطاني', 'Majed Al-Qahtani, Esq.',
                'محامٍ ومستشار في التقاضي والمرافعات والقضايا العقارية', 'Senior Litigation & Real Estate Attorney',
                'بكالوريوس الأنظمة • محامٍ مقيد ومترافع', 'LL.B. in Law • Licensed Trial & Real Estate Attorney',
                16, 740, 4.9, 450,
                'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=700&q=85',
                'يتولى إعداد اللوائح والمذكرات والمرافعة في القضايا التجارية والعقارية والمدنية بدقة عالية.',
                'Focused on legal pleadings, court advocacy, and commercial and real estate litigation.'
            ],
            [
                'الأستاذة هدى الزهراني', 'Huda Al-Zahrani, Esq.',
                'مستشارة نظام العمل والموارد البشرية وتسوية النزاعات', 'Labor Law & Workplace Advisory Counsel',
                'ماجستير الأنظمة العمالية • خبيرة تسوية منازعات', 'LL.M. in Labor Regulations • Dispute Resolution Specialist',
                12, 460, 4.9, 380,
                'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=700&q=85',
                'تقدم المشورة للشركات والموظفين حول عقود العمل، مكافأة نهاية الخدمة، واللوائح الداخلية.',
                'Advising organizations and professionals on employment contracts, end-of-service rights, and HR policies.'
            ],
            [
                'الأستاذ سامي الحربي', 'Sami Al-Harbi, Esq.',
                'مستشار القانون الرقمي وحماية البيانات والمنصات', 'Digital Law, Data Privacy & Commercial Counsel',
                'ماجستير القانون والابتكار • مستشار امتثال', 'LL.M. in Law & Innovation • Compliance Advisor',
                11, 350, 4.8, 390,
                'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=700&q=85',
                'متخصص في صياغة شروط الاستخدام وسياسات الخصوصية وعقود الخدمات الرقمية وحماية البيانات.',
                'Specializing in platform terms, privacy policies, digital service contracts, and data compliance.'
            ],
            [
                'الأستاذة نوره السبيعي', 'Noura Al-Subaie, Esq.',
                'مستشارة قانونية في القضايا المدنية والصلح والتوثيق', 'Civil Advisory & Amicable Settlement Counsel',
                'بكالوريوس الشريعة والقانون • مستشارة قانونية', 'LL.B. in Sharia & Law • Civil Legal Consultant',
                13, 490, 4.9, 370,
                'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=700&q=85',
                'خبرة في صياغة التسويات والاتفاقيات المدنية وتقديم الاستشارات الوقائية لحفظ الحقوق.',
                'Experienced in drafting civil settlement agreements and preventive legal advisories.'
            ]
        ];
        foreach ($docs as $doc) {
            $insDoc->execute($doc);
        }
    }

    // Seed 6 Comprehensive Legal Advice Guides (Rich Practical Tips!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM legal_guides")->fetchColumn() === 0) {
        $insG = $pdo->prepare("INSERT INTO legal_guides (slug, category_ar, category_en, title_ar, title_en, read_minutes, author_name, excerpt_ar, excerpt_en, tips_ar, tips_en, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $guides = [
            [
                'before-signing-contracts',
                'نصائح العقود والاتفاقيات', 'Contract Best Practices',
                '7 نصائح قانونية ذهبية قبل توقيع أي عقد أو اتفاقية مالية',
                '7 Essential Legal Tips Before Signing Any Contract',
                7, 'Dr. Adel Al-Rashidi',
                'كيف تقرأ بنود العقد بوعي قانوني وتتحقق من الالتزامات والشرط الجزائي وآلية إنهاء العقد قبل وضع توقيعك.',
                'How to read contract clauses carefully and verify obligations, penalties, and termination rights before signing.',
                "1. اقرأ العقد كاملاً بما في ذلك الملاحق والجداول المرفقة ولا تكتفِ بالعناوين أو الملخصات الشفهية.\n2. تأكد من تحديد نطاق العمل أو الخدمة بدقة متناهية لتجنب الخلاف حول ما هو مشمول وما هو خارج العقد.\n3. راجع بند الشرط الجزائي والتعويضات وتأكد من تناسبه مع قيمة العقد وعدالته للطرفين.\n4. تحقق من شروط الإلغاء أو الفسخ ومدة الإشعار المسبق المطلوبة قبل إنهاء التعاقد.\n5. احرص على أن تكون جميع التعديلات أو الوعود الإضافية مكتوبة وموقّعة من الطرفين.\n6. حدد بوضوح جهة الاختصاص القضائي أو مكان التحكيم في حال نشوء خلاف.\n7. استشر محامياً مختصاً قبل التوقيع على العقود طويلة الأجل أو ذات القيمة المالية العالية.",
                "1. Read the entire agreement including annexes and schedules—never rely solely on verbal assurances.\n2. Ensure deliverables and scope of work are clearly defined to avoid future disputes.\n3. Review penalty and indemnification clauses to confirm proportionality and fairness.\n4. Check termination conditions, renewal terms, and required advance notice periods.\n5. Put any negotiated promises or amendments in writing signed by authorized parties.\n6. Verify governing law and dispute resolution or arbitration forums.\n7. Consult a qualified legal advisor before signing high-value or long-term commitments.",
                'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'protecting-rights-in-disputes',
                'إدارة النزاعات والأدلة', 'Dispute & Evidence Tips',
                'كيف تحفظ حقوقك وتوثق أدلتك القانونية منذ بداية أي خلاف؟',
                'How to Document Evidence & Safeguard Your Legal Rights Early',
                6, 'Majed Al-Qahtani, Esq.',
                'خطوات عملية لتوثيق المراسلات والدفعات والفواتير وحفظ حقوقك القانونية بأسلوب منظم ومقبول أمام الجهات المختصة.',
                'Practical steps to preserve written communications, invoices, and proof of performance to protect your position.',
                "1. اجعل التواصل قدر الإمكان عبر قنوات موثقة ومكتوبة (البريد الإلكتروني الرسمي أو المراسلات الموثقة) واحتفظ بنسخ منها.\n2. احتفظ بجميع العقود، الفواتير، إيصالات التحويل البنكي، ومحاضر الاستلام والتسليم مرتبة زمنياً.\n3. وثّق أي تأخير أو خلل في التنفيذ بإشعار مكتوب واضح في حينه ولا تؤجل الإثبات لوقت متأخر.\n4. تجنب التصعيد أو نشر معلومات قد تضر بموقفك القانوني قبل استشارة محاميك.\n5. اطلب تقييماً قانونياً مبكراً للمستندات لتحديد قوة موقفك والخيارات المتاحة أمامك.",
                "1. Keep key communications in traceable written channels such as official email and retain complete records.\n2. Organize contracts, invoices, bank transfer receipts, and delivery sign-offs chronologically.\n3. Record performance delays or defects in writing promptly rather than waiting until escalation.\n4. Avoid public or impulsive statements that could affect your legal standing prior to counsel review.\n5. Seek an early legal assessment of your documents to evaluate your position and options.",
                'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'partnership-and-business-setup',
                'تأسيس الشركات والشراكات', 'Business & Partnership Tips',
                'إرشادات هامة قبل الدخول في شراكة تجارية أو تأسيس شركة جديدة',
                'Key Legal Guidelines Before Entering a Business Partnership',
                6, 'Reem Al-Abdullah, Esq.',
                'نقاط جوهرية تحمي الشركاء وتنظّم رأس المال وصلاحيات الإدارة وآلية التخارج أو حل الخلافات مستقبلاً.',
                'Core legal safeguards covering capital contributions, management authority, profit distribution, and exit rules.',
                "1. وثّق اتفاقية الشركاء بوضوح قبل بدء العمل الفعلي وحدد حصة كل شريك ونوع مساهمته (نقدية أو عينية أو عمل).\n2. حدد بدقة صلاحيات الإدارة والتوقيع والالتزام المالي حتى لا ينفرد طرف بقرارات تلزم الجميع دون علمهم.\n3. نظّم آلية توزيع الأرباح وتغطية الخسائر وكيفية اتخاذ القرارات المصيرية.\n4. ضع قواعد واضحة لآلية التخارج أو بيع الحصص أو انضمام شركاء جدد مستقبلاً.\n5. احرص على الالتزام بالكيان النظامي المناسب لحجم نشاطك ومخاطره.",
                "1. Put a clear shareholder agreement in place before operations begin, specifying capital and contribution roles.\n2. Define signing authority and financial commitment limits to prevent unauthorized obligations.\n3. Establish transparent rules for profit distribution, expense allocation, and major decisions.\n4. Include clear provisions for partner buyouts, share transfers, or admitting new partners.\n5. Select a legal entity structure suited to your operational risk and growth plans.",
                'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'employment-contracts-rights',
                'نصائح قانون العمل', 'Employment Law Tips',
                'ما الذي يجب مراجعته في عقد العمل وحقوق الطرفين؟',
                'What to Review in Employment Contracts & Workplace Rights',
                5, 'Huda Al-Zahrani, Esq.',
                'إرشادات واضحة لكل من الموظف وصاحب العمل حول مدة العقد، الأجر والبدلات، فترة التجربة، وإنهاء العلاقة التعاقدية.',
                'Clear guidance for both employers and employees regarding contract duration, compensation, probation, and notice.',
                "1. راجع المسمى الوظيفي، قيمة الراتب الأساسي والبدلات، ومواعيد صرف المستحقات بوضوح.\n2. تحقق من تفاصيل فترة التجربة وشروطها ومدتها النظامية قبل المباشرة.\n3. راجع بنود ساعات العمل، الإجازات السنوية، ومكافأة نهاية الخدمة.\n4. انتبه لقيود عدم المنافسة أو السرية بعد انتهاء العلاقة التعاقدية وتأكد من معقوليتها.\n5. التزم بالإشعار النظامي عند الرغبة في إنهاء العقد واحتفظ بنسخة موقّعة من العقد والمستندات.",
                "1. Review job title, base salary, allowances, and payroll dates carefully before signing.\n2. Verify probation period terms and duration in alignment with applicable labor rules.\n3. Check working hours, annual leave entitlements, and end-of-service benefit calculations.\n4. Review post-employment confidentiality and non-compete clauses for clarity and scope.\n5. Follow statutory notice periods upon termination and keep copies of all signed agreements.",
                'https://images.unsplash.com/photo-1521791055366-0d553872125f?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'real-estate-contracts-tips',
                'نصائح العقود العقارية', 'Real Estate Legal Tips',
                'نصائح قانونية لحماية حقوقك في عقود الإيجار والبيع العقاري',
                'Legal Tips for Protecting Your Rights in Leases & Property Deals',
                5, 'Majed Al-Qahtani, Esq.',
                'خطوات وقائية للتحقق من الصك والالتزامات والدفعات والصيانة قبل إبرام أي صفقة أو عقد إيجار.',
                'Preventive checks on property deeds, payment schedules, maintenance duties, and lease terms.',
                "1. تحقق من صفة المؤجر أو البائع وصحة مستندات الملكية والبيانات العقارية قبل دفع أي مبالغ.\n2. حدد قيمة الإيجار أو الثمن، مواعيد السداد، وآلية سداد الرسوم أو الخدمات بوضوح تام.\n3. وثّق حالة العقار عند الاستلام والتسليم لتجنب النزاعات حول الصيانة أو الأضرار.\n4. اقرأ شروط التجديد والإخلاء والتعويض بدقة قبل التوقيع.",
                "1. Verify the landlord or seller’s authority and property documentation before making payments.\n2. Clearly specify rent or purchase price, payment dates, and responsibility for utilities or fees.\n3. Document property condition at handover to prevent disputes over wear and maintenance.\n4. Carefully review renewal, notice, and vacating terms prior to signing.",
                'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1100&q=85'
            ],
            [
                'brand-and-privacy-protection',
                'الملكية الفكرية والخصوصية', 'IP & Digital Privacy Tips',
                'حماية العلامة التجارية وبيانات المستخدمين في المشاريع والمنصات',
                'Protecting Your Brand & User Data in Modern Ventures',
                5, 'Sami Al-Harbi, Esq.',
                'لماذا يجب توثيق علامتك التجارية وسياسة الخصوصية مبكراً لحماية مشروعك من النزاعات والمخالفات النظامية.',
                'Why early trademark protection and clear privacy terms safeguard your brand and reduce legal exposure.',
                "1. افحص توفر الاسم والشعار والعلامة التجارية قبل إطلاق الهوية البصرية أو الحملات التسويقية.\n2. وفّر سياسة خصوصية وشروط استخدام واضحة تبين كيفية جمع البيانات وحمايتها واستخدامها.\n3. استخدم اتفاقيات عدم الإفصاح (NDA) عند مشاركة الأفكار أو الخطط أو البيانات الحساسة مع أطراف أخرى.",
                "1. Check name, logo, and trademark availability before investing heavily in brand rollouts.\n2. Publish clear terms of service and privacy notices explaining data collection and safeguards.\n3. Use non-disclosure agreements (NDAs) when sharing proprietary plans or sensitive information.",
                'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1100&q=85'
            ]
        ];
        foreach ($guides as $g) {
            $insG->execute($g);
        }
    }

    // Seed Sample Consultation for Demo Client
    if ((int)$pdo->query("SELECT COUNT(*) FROM consultations")->fetchColumn() === 0) {
        $nextDate = date('Y-m-d', strtotime('+2 days'));
        $pdo->prepare("INSERT INTO consultations (case_ref, user_id, client_name, client_phone, practice_name, attorney_name, preferred_date, preferred_time, matter_type, details, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['LAW-3011', $demoUserId, 'مها الحربي', '+966 54 720 1980', 'صياغة ومراجعة العقود والاتفاقيات', 'الأستاذة ريم العبدالله', $nextDate, '11:30 AM', 'مراجعة عقد شراكة وتوريد', 'مراجعة بنود المسؤولية والفسخ قبل التوقيع النهائي', 'scheduled']);
    }

    $defaults = [
        'site_name' => 'Al-Mizan Legal Chambers & Advisory',
        'slider_interval_ms' => '4500'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("Database Error: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}

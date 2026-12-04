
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

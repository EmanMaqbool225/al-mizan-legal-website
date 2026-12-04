# Al-Mizan Legal Chambers and Advisory

A bilingual (Arabic and English) full-stack web platform built for law firms and legal advisory practices using PHP and MySQL, featuring a wide layout, calm and authoritative styling, and clear typography.

## Live Demo

https://eman-pro.alwaysdata.net/al-mizan-legal/

## Key Features and Pages

- Auto-rotating welcome showcase with high-resolution legal imagery and minimal bottom indicators without navigation arrows.
- `index.php`: Full landing page featuring the welcome gallery, trust indicators, practice areas, legal advisors, preventive legal guidance, and consultation booking callouts.
- `practices.php`: Guide covering eight legal practice areas: corporate law and governance, contract drafting and review, litigation and arbitration, labor law, real estate law, intellectual property, digital law and data protection, and amicable dispute resolution.
- `attorneys.php`: Profiles of legal advisors and attorneys along with their areas of expertise.
- `guides.php`: Step-by-step legal advice covering pre-contract checks, evidence preservation, commercial partnerships, employment contracts, real estate agreements, and intellectual property.
- `consultation.php` and `my-consultations.php`: Consultation appointment booking and management backed by MySQL.
- `login.php`: Client portal with a ready-to-use demo client account.
- `admin/login.php`: Private administration panel for publishing and managing legal guides and advice.

## Local Setup (XAMPP)

1. Move the `al-mizan-legal` folder into `C:\xampp\htdocs\al-mizan-legal`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/al-mizan-legal/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Client Account:** Use the demo login button in the top bar or sign in with `client@almizan-law.org` / `demo1234`.
- **Admin Panel:** Open `http://localhost/al-mizan-legal/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/al-mizan-legal/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.

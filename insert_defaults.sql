-- ================================================================
-- Menkorer Construction — Default Data Insert
-- Run this in phpMyAdmin SQL tab (NOT as file import)
-- OR import this file alone
-- ================================================================

-- 1. Social + about image settings (note: team.whatsapp_url and tenders/jobs.image_path are already in database.sql)
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value_en`, `setting_value_am`) VALUES
('telegram_url',   '#', '#'),
('tiktok_url',     '#', '#'),
('instagram_url',  '#', '#'),
('twitter_url',    '#', '#'),
('whatsapp_number','#', '#'),
('about_image',    'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80', 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80');

-- 3. Default Projects (3 completed + 3 ongoing)
INSERT INTO `projects`
  (`id`,`title_en`,`title_am`,`description_en`,`description_am`,`category`,`status`,`client_en`,`client_am`,`location_en`,`location_am`,`start_date`,`end_date`,`is_featured`,`sort_order`)
VALUES
(1,
 'Debre Markos-Bichena Road Rehabilitation',
 'ደብረ ማርቆስ-ቢቸና የመንገድ ማሻሻያ',
 'Full rehabilitation of 42km asphalt road connecting Debre Markos and Bichena, including drainage works and road marking.',
 '42 ኪሜ አስፋልት መንገድ ከደብረ ማርቆስ ወደ ቢቸና ሙሉ ማሻሻያ፣ ፍሳሽ ሥራዎችን እና የመንገድ ምልክቶችን ጨምሮ።',
 'road','completed',
 'Amhara Roads Authority','የአማራ መንገዶች ባለሥልጣን',
 'Debre Markos, East Gojjam','ደብረ ማርቆስ፣ ምስራቅ ጎጃም',
 '2021-03-01','2022-11-30',1,1),
(2,
 'Debre Markos University Staff Housing',
 'ደብረ ማርቆስ ዩኒቨርሲቲ የሠራተኞች መኖሪያ',
 'Construction of 24-unit residential buildings for university academic staff, including road and utility connections.',
 '24 ዩኒት የዩኒቨርሲቲ አካዳሚክ ሠራተኞች የመኖሪያ ሕንፃዎች ግንባታ፣ የመንገድ እና የአቅርቦት ግንኙነቶችን ጨምሮ።',
 'building','completed',
 'Debre Markos University','ደብረ ማርቆስ ዩኒቨርሲቲ',
 'Debre Markos, Amhara','ደብረ ማርቆስ፣ አማራ',
 '2020-06-01','2022-05-30',0,2),
(3,
 'East Gojjam Zone Irrigation Canal',
 'ምስራቅ ጎጃም ዞን የመስኖ ቦይ',
 'Construction of 18km irrigation canal with intake structures and distribution network for 2000 hectares of farmland.',
 '2000 ሔክታር የእርሻ መሬት ለ18 ኪሜ የመስኖ ቦይ ግንባታ ከቀፎ መዋቅሮች እና የስርጭት አውታር ጋር።',
 'drainage','completed',
 'Amhara Agricultural Bureau','የአማራ ግብርና ቢሮ',
 'East Gojjam Zone','ምስራቅ ጎጃም ዞን',
 '2019-09-01','2021-08-31',0,3),
(4,
 'Debre Markos Ring Road Construction',
 'ደብረ ማርቆስ ቀለበት መንገድ ግንባታ',
 'Construction of 12km ring road around Debre Markos city including culverts, signage and street lighting.',
 '12 ኪሜ ቀለበት መንገድ ዙሪያ ደብረ ማርቆስ ከተማ ከጉሮሮ ቱቦዎች፣ ምልክቶች እና የጎዳና መብራቶች ጋር።',
 'road','ongoing',
 'Debre Markos City Administration','የደብረ ማርቆስ ከተማ አስተዳደር',
 'Debre Markos City','ደብረ ማርቆስ ከተማ',
 '2023-07-01',NULL,1,4),
(5,
 'East Gojjam Zone Administrative Building',
 'ምስራቅ ጎጃም ዞን አስተዳደር ሕንፃ',
 'Multi-storey administrative headquarters for East Gojjam Zone, featuring modern offices, conference halls and parking.',
 'የምስራቅ ጎጃም ዞን ዘመናዊ ቢሮዎችን፣ የስብሰባ አዳራሾችን እና ፓርኪንግ ያካተተ ባለብዙ ፎቅ አስተዳደር ዋና መሥሪያ ቤት።',
 'building','ongoing',
 'East Gojjam Zone Administration','ምስራቅ ጎጃም ዞን አስተዳደር',
 'Debre Markos, East Gojjam','ደብረ ማርቆስ፣ ምስራቅ ጎጃም',
 '2024-01-15',NULL,0,5),
(6,
 'Motta-Dejen Road Upgrade',
 'ሞጣ-ደጀን መንገድ ማሻሻያ',
 'Upgrading 28km gravel road to asphalt standard including bridge rehabilitation and slope stabilization.',
 '28 ኪሜ ጠጠር መንገድ ወደ አስፋልት ደረጃ ማሻሻያ ከድልድይ ማደስ እና ቁልቁለት ማረጋጋትን ጨምሮ።',
 'road','ongoing',
 'Amhara Roads Authority','የአማራ መንገዶች ባለሥልጣን',
 'Motta to Dejen, East Gojjam','ሞጣ ወደ ደጀን፣ ምስራቅ ጎጃም',
 '2024-03-01',NULL,0,6)
ON DUPLICATE KEY UPDATE `title_en` = VALUES(`title_en`);

-- 4. Default Tenders (4)
INSERT INTO `tenders`
  (`id`,`title_en`,`title_am`,`description_en`,`description_am`,`category`,`deadline`,`contact_en`,`contact_am`,`is_active`)
VALUES
(1,
 'Supply of Aggregates and Sand - Debre Markos Ring Road',
 'ጠጠር እና አሸዋ አቅርቦት - ደብረ ማርቆስ ቀለበት መንገድ',
 'We invite qualified suppliers to bid for the supply of crushed aggregates and river sand for the Debre Markos Ring Road project.',
 'ለደብረ ማርቆስ ቀለበት መንገድ ፕሮጀክት የተፈጨ ጠጠር እና የወንዝ አሸዋ አቅርቦት ብቁ አቅራቢዎችን እንጋብዛለን።',
 'procurement','2025-06-30',
 'procurement@menkorer.com | +251 918 000 000',
 'procurement@menkorer.com | +251 918 000 000',1),
(2,
 'Subcontract - Electrical Works, Zone Administrative Building',
 'ንዑስ ስምምነት - ኤሌክትሪካል ሥራዎች፣ ዞን አስተዳደር ሕንፃ',
 'Subcontracting electrical installation works including HV/LV panels, wiring, emergency systems and external lighting.',
 'ባለብዙ ፎቅ ሕንፃ ኤሌክትሪካል ጭነት ሥራዎች ንዑስ ስምምነት፣ HV/LV ፓኔሎችን እና ሽቦ ማጥለቅን ጨምሮ።',
 'subcontractor','2025-07-15',
 'projects@menkorer.com | +251 911 000 000',
 'projects@menkorer.com | +251 911 000 000',1),
(3,
 'Rental of Heavy Machinery - Motta-Dejen Road',
 'ከባድ ማሽነሪ ኪራይ - ሞጣ-ደጀን መንገድ',
 'We seek to rent motor graders, compactors and water bowsers for road grading and compaction on the Motta-Dejen upgrade project.',
 'ለሞጣ-ደጀን ፕሮጀክት ሞተር ግሬደሮችን፣ ኮምፓክቶሮችን እና የውሃ ታንከሮችን ለኪራይ እንፈልጋለን።',
 'procurement','2025-07-31',
 'equipment@menkorer.com | +251 918 000 000',
 'equipment@menkorer.com | +251 918 000 000',1),
(4,
 'Supply of Cement and Steel - Administrative Building',
 'ሲሚንቶ እና ብረት አቅርቦት - አስተዳደር ሕንፃ',
 'Invitation for bids for bulk supply of OPC cement (1200 tonnes) and reinforcement bars (350 tonnes).',
 'OPC ሲሚንቶ (1200 ቶን) እና የማጠናከሪያ ብረቶች (350 ቶን) ቡልክ አቅርቦት ጨረታ ጥሪ።',
 'supplier','2025-08-15',
 'procurement@menkorer.com | +251 918 000 000',
 'procurement@menkorer.com | +251 918 000 000',1)
ON DUPLICATE KEY UPDATE `title_en` = VALUES(`title_en`);

-- 5. Default Jobs/Careers (4)
INSERT INTO `jobs`
  (`id`,`title_en`,`title_am`,`description_en`,`description_am`,`requirements_en`,`requirements_am`,`job_type`,`location_en`,`location_am`,`deadline`,`contact_en`,`contact_am`,`is_active`)
VALUES
(1,
 'Senior Civil Engineer',
 'ከፍተኛ ሲቪል መሐንዲስ',
 'We are looking for an experienced Senior Civil Engineer to lead road and infrastructure projects across the Amhara Region.',
 'በአማራ ክልል ውስጥ የመንገድ እና የመሠረተ ልማት ፕሮጀክቶችን ለመምራት ልምድ ያለው ከፍተኛ ሲቪል መሐንዲስ እንፈልጋለን።',
 'BSc/MSc in Civil Engineering, 5+ years road construction experience, AutoCAD skills, valid engineering license',
 'ሲቪል ኢንጂነሪንግ ዲግሪ፣ 5+ ዓመት የመንገድ ግንባታ ልምድ፣ AutoCAD ክህሎት፣ ቀሪ የምህንድስና ፈቃድ',
 'full-time','Debre Markos, Amhara','ደብረ ማርቆስ፣ አማራ',
 '2025-07-31','hr@menkorer.com | +251 918 000 000','hr@menkorer.com | +251 918 000 000',1),
(2,
 'Heavy Equipment Operator',
 'ከባድ መሳሪያ ኦፕሬተር',
 'Experienced operators needed for motor graders, bulldozers, and excavators for ongoing road projects.',
 'ለቀጣይ የመንገድ ፕሮጀክቶች ሞተር ግሬደሮች፣ ቡልዶዘሮች እና ቁፋሪዎችን ሊያካሂዱ የሚችሉ ልምድ ያላቸው ኦፕሬተሮች ያስፈልጋሉ።',
 'Valid equipment operator certificate, 3+ years operating experience, ability to work on field sites',
 'ቀሪ የመሳሪያ ኦፕሬተር ሰርተፍኬት፣ 3+ ዓመት ልምድ፣ በሜዳ ቦታ ለመሥራት ዝግጁነት',
 'full-time','Debre Markos and field sites','ደብረ ማርቆስ እና የሜዳ ቦታዎች',
 '2025-08-15','hr@menkorer.com | +251 918 000 000','hr@menkorer.com | +251 918 000 000',1),
(3,
 'Site Supervisor - Building Construction',
 'የቦታ ሱፐርቫይዘር - ህንፃ ግንባታ',
 'We need a Site Supervisor to oversee daily construction activities and ensure quality standards for our building projects.',
 'ለህንፃ ፕሮጀክቶቻችን ዕለታዊ ግንባታ እንቅስቃሴዎችን ለመቆጣጠር እና የጥራት ደረጃዎችን ለማረጋገጥ የቦታ ሱፐርቫይዘር ያስፈልጋናል።',
 'Diploma/BSc in Construction Technology, 4+ years site supervision experience, leadership skills',
 'የግንባታ ቴክኖሎጂ ዲፕሎማ/ዲግሪ፣ 4+ ዓመት የቦታ ቁጥጥር ልምድ፣ አመራር ክህሎት',
 'full-time','Debre Markos, Amhara','ደብረ ማርቆስ፣ አማራ',
 '2025-08-31','hr@menkorer.com | +251 911 000 000','hr@menkorer.com | +251 911 000 000',1),
(4,
 'Accountant / Finance Officer',
 'አካውንታንት / ፋይናንስ ኦፊሰር',
 'A Finance Officer is required to manage project accounts, payroll, and financial reporting for our construction operations.',
 'ለግንባታ ሥራዎቻችን የፕሮጀክት ሂሳቦችን፣ ደሞዝ ክፍያን እና የፋይናንስ ሪፖርት ለማስተዳደር የፋይናንስ ኦፊሰር ያስፈልጋናል።',
 'BSc in Accounting or Finance, 3+ years accounting experience, proficiency in accounting software',
 'የሂሳብ ወይም ፋይናንስ ዲግሪ፣ 3+ ዓመት የሂሳብ ልምድ፣ ሂሳብ ሶፍትዌር ክህሎት',
 'full-time','Debre Markos, Amhara','ደብረ ማርቆስ፣ አማራ',
 '2025-09-30','hr@menkorer.com | +251 918 000 000','hr@menkorer.com | +251 918 000 000',1)
ON DUPLICATE KEY UPDATE `title_en` = VALUES(`title_en`);

-- 6. Remove all video entries from media table
DELETE FROM `media` WHERE `file_type` = 'video';

-- 9. Partners table
CREATE TABLE IF NOT EXISTS `partners` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `name_en`         VARCHAR(200) NOT NULL,
    `name_am`         VARCHAR(200) NOT NULL DEFAULT '',
    `logo_path`       VARCHAR(500) DEFAULT NULL,
    `cover_image`     VARCHAR(500) DEFAULT NULL,
    `website_url`     VARCHAR(500) DEFAULT NULL,
    `facebook_url`    VARCHAR(500) DEFAULT NULL,
    `telegram_url`    VARCHAR(500) DEFAULT NULL,
    `linkedin_url`    VARCHAR(500) DEFAULT NULL,
    `description_en`  TEXT,
    `description_am`  TEXT,
    `sort_order`      INT DEFAULT 0,
    `is_active`       TINYINT(1) DEFAULT 1,
    `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Default Partners (3)
INSERT IGNORE INTO `partners`
  (`id`,`name_en`,`name_am`,`description_en`,`description_am`,`website_url`,`sort_order`,`is_active`)
VALUES
(1,
 'Amhara Roads Authority',
 'የአማራ መንገዶች ባለሥልጣን',
 'Our primary road construction client. We have successfully delivered multiple road rehabilitation and construction projects across the Amhara Region under their supervision.',
 'ዋናው የመንገድ ግንባታ ደንበኛችን። በአማራ ክልል ውስጥ ብዙ የመንገድ ማሻሻያ እና ግንባታ ፕሮጀክቶችን በስኬት አቅርበናል።',
 'https://ara.gov.et', 1, 1),
(2,
 'Debre Markos University',
 'ደብረ ማርቆስ ዩኒቨርሲቲ',
 'Long-term institutional partnership for construction of staff housing, office buildings, and campus infrastructure development projects.',
 'ለሠራተኞች መኖሪያ ቤቶች፣ ቢሮ ሕንፃዎች እና የካምፓስ መሠረተ ልማት ልማት ፕሮጀክቶች ረዥም ጊዜ ተቋማዊ አጋርነት።',
 'https://dmu.edu.et', 2, 1),
(3,
 'Amhara Agricultural Bureau',
 'የአማራ ክልል ግብርና ቢሮ',
 'Partnership in irrigation infrastructure development, including construction of canals, water distribution networks, and rural development projects.',
 'የሰርጓጅ መሠረተ ልማት ልማት አጋርነት፣ ቦዮችን፣ የውሃ ስርጭት አውታሮችን እና የገጠር ልማት ፕሮጀክቶችን ጨምሮ።',
 NULL, 3, 1);

-- 11. Default Testimonials (3)
INSERT INTO `testimonials`
  (`id`,`author_en`,`author_am`,`position_en`,`position_am`,`content_en`,`content_am`,`rating`,`is_active`,`sort_order`)
VALUES
(1,
 'Ato Belay Tadesse',
 'አቶ በላይ ታደሰ',
 'Project Coordinator, Amhara Roads Authority',
 'የፕሮጀክት ቅንጅተኛ፣ የአማራ መንገዶች ባለሥልጣን',
 'Menkorer Construction delivered the Debre Markos-Bichena road rehabilitation project on time and to the highest standard. Their team was professional, equipment was modern, and quality of work was excellent. We look forward to more projects together.',
 'መንቆረር ኮንስትራክሽን የደብረ ማርቆስ-ቢቸና መንገድ ማሻሻያ ፕሮጀክትን በወቅቱ እና በከፍተኛ ደረጃ አቅርቧል። ቡድናቸው ሙያዊ፣ ማሽነሪያቸው ዘመናዊ እና የሥራ ጥራታቸው አስደናቂ ነበር።',
 5, 1, 1),
(2,
 'Dr. Mulugeta Alemu',
 'ዶ/ር ሙሉጌታ አለሙ',
 'Vice President for Administration, Debre Markos University',
 'የአስተዳደር ምክትል ፕሬዝደንት፣ ደብረ ማርቆስ ዩኒቨርሲቲ',
 'The staff housing project was completed to our complete satisfaction. Menkorer Construction showed great attention to detail, maintained clear communication throughout, and the final buildings exceeded our expectations in both quality and finish.',
 'የሠራተኞች መኖሪያ ፕሮጀክት ሙሉ እርካታ ተጠናቋል። መንቆረር ኮንስትራክሽን ዝርዝሮችን በጥንቃቄ ተከታተሉ፣ ግልጽ ግንኙነት ጠበቁ፣ የመጨረሻ ሕንፃዎቹ ከሚጠበቀው በላይ ነበሩ።',
 5, 1, 2),
(3,
 'Ato Getachew Haile',
 'አቶ ጌታቸው ሃይሌ',
 'Head of Infrastructure, East Gojjam Zone',
 'የመሠረተ ልማት ኃላፊ፣ ምስራቅ ጎጃም ዞን',
 'We have worked with Menkorer Construction on multiple projects and they consistently deliver. Their machinery fleet is impressive, their engineers are highly competent, and they always find solutions to on-site challenges. Highly recommended.',
 'ከመንቆረር ኮንስትራክሽን ጋር በብዙ ፕሮጀክቶች ሰርተናል እና ሁሌም ያቀርባሉ። የማሽነሪ ፍሎሪያቸው አስደናቂ፣ መሐንዲሶቻቸው ብቁ ናቸው። ለሁሉም ይመከራሉ።',
 5, 1, 3)
ON DUPLICATE KEY UPDATE `author_en` = VALUES(`author_en`);

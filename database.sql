
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200),
    email VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO admin_users (username, password, full_name, email) VALUES
('admin', '$2y$10$no1aTfC9VUa.nh4/tp749eSrSPBN3RRfJPv5kEe59deVey.Lz.uEO', 'Super Admin', 'admin@menkorer.com');

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value_en TEXT,
    setting_value_am TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO settings (setting_key, setting_value_en, setting_value_am) VALUES
('site_name_en', 'Menkorer Construction', 'መንቆረር ኮንስትራክሽን'),
('site_name_am', 'Menkorer Construction', 'መንቆረር ኮንስትራክሽን'),
('tagline_en', 'Building the Future of Ethiopia', 'የኢትዮጵያን ወደፊት እየገነባን'),
('tagline_am', 'Building the Future of Ethiopia', 'የኢትዮጵያን ወደፊት እየገነባን'),
('phone1', '+251 918 000 000', '+251 918 000 000'),
('phone2', '+251 911 000 000', '+251 911 000 000'),
('email', 'info@menkorer.com', 'info@menkorer.com'),
('address_en', 'Debre Markos, East Gojjam, Amhara Region, Ethiopia', 'ደብረ ማርቆስ፣ ምስራቅ ጎጃም፣ አማራ ክልል፣ ኢትዮጵያ'),
('address_am', 'Debre Markos, East Gojjam, Amhara Region, Ethiopia', 'ደብረ ማርቆስ፣ ምስራቅ ጎጃም፣ አማራ ክልል፣ ኢትዮጵያ'),
('about_profile_en', 'Menkorer Construction is a leading engineering and construction company based in Debre Markos, Ethiopia. Founded with a commitment to quality and timely delivery, we specialize in road construction, building construction, infrastructure development, and heavy machinery rental.', 'መንቆረር ኮንስትራክሽን በደብረ ማርቆስ፣ ኢትዮጵያ ውስጥ ቀዳሚ የምህንድስና እና የግንባታ ኩባንያ ነው። ጥራትን እና ወቅታዊ አቅርቦትን ቁርጠኝነት ይዞ የተቋቋመ ሲሆን፣ የመንገድ ግንባታ፣ ህንፃ ግንባታ፣ የመሠረተ ልማት ልማት እና ከባድ ማሽነሪ ኪራይ ላይ ያተኮርን ነው።'),
('about_profile_am', 'Menkorer Construction is a leading engineering and construction company based in Debre Markos, Ethiopia.', 'መንቆረር ኮንስትራክሽን በደብረ ማርቆስ፣ ኢትዮጵያ ውስጥ ቀዳሚ የምህንድስና እና የግንባታ ኩባንያ ነው።'),
('about_vision_en', 'To be the most trusted and innovative construction company in Ethiopia, delivering world-class infrastructure that transforms communities.', 'ማህበረሰቦችን የሚለውጥ የዓለም ደረጃ መሠረተ ልማት አቅርቦት ላይ፣ በኢትዮጵያ ውስጥ እጅግ የሚታመን እና ፈጠራ ያለው የግንባታ ኩባንያ መሆን።'),
('about_vision_am', 'To be the most trusted and innovative construction company in Ethiopia.', 'በኢትዮጵያ ውስጥ እጅግ የሚታመን እና ፈጠራ ያለው የግንባታ ኩባንያ መሆን።'),
('about_mission_en', 'To provide high-quality, cost-effective engineering and construction services that enhance infrastructure development across Ethiopia, using modern technology and an experienced workforce.', 'ዘመናዊ ቴክኖሎጂ እና ልምድ ያለው የሰው ሃይልን በመጠቀም፣ በኢትዮጵያ ውስጥ ከፍተኛ ጥራት ያላቸው የምህንድስና እና የግንባታ አገልግሎቶችን ማቅረብ።'),
('about_mission_am', 'To provide high-quality construction services.', 'ዘመናዊ ቴክኖሎጂ እና ልምድ ያለው የሰው ሃይልን በመጠቀም ከፍተኛ ጥራት ያላቸው የምህንድስና እና የግንባታ አገልግሎቶችን ማቅረብ።'),
('map_lat', '10.3333', '10.3333'),
('map_lng', '37.7333', '37.7333'),
('facebook_url', '#', '#'),
('linkedin_url', '#', '#'),
('youtube_url', '#', '#'),
('footer_text_en', '© 2024 Menkorer Construction. All Rights Reserved.', '© 2024 መንቆረር ኮንስትራክሽን። መብቱ በህግ የተጠበቀ ነው።');

CREATE TABLE IF NOT EXISTS slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(500) NOT NULL,
    title_en VARCHAR(300),
    title_am VARCHAR(300),
    subtitle_en TEXT,
    subtitle_am TEXT,
    btn_text_en VARCHAR(100),
    btn_text_am VARCHAR(100),
    btn_url VARCHAR(300),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO slides (image_path, title_en, title_am, subtitle_en, subtitle_am, btn_text_en, btn_text_am, btn_url, sort_order) VALUES
('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80', 'Building Ethiopia''s Future', 'የኢትዮጵያን ወደፊት እየገነባን', 'Expert road, building and infrastructure construction across Amhara Region', 'በአማራ ክልል የተሻለ መሠረተ ልማት ለማቅረብ ቁርጠኞች ነን', 'View Our Projects', 'ፕሮጀክቶቻችንን ይመልከቱ', '/projects.php', 1),
('https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=1600&q=80', 'Excellence in Every Project', 'በእያንዳንዱ ፕሮጀክት ብቃት', 'Delivering quality construction services since our founding in Debre Markos', 'ጥራት ያለው ግንባታ አገልግሎት ከጅምሩ ጀምሮ', 'About Us', 'ስለ እኛ', '/about.php', 2),
('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80', 'Modern Machinery and Expert Teams', 'ዘመናዊ ማሽነሪ እና ልምድ ያላቸው ቡድኖች', 'Heavy equipment and skilled engineers for every construction challenge', 'ለማንኛውም የግንባታ ፈተና ከባድ መሳሪያዎች እና ብቁ መሐንዲሶች', 'Our Services', 'አገልግሎቶቻችን', '/services.php', 3);

CREATE TABLE IF NOT EXISTS stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label_en VARCHAR(150) NOT NULL,
    label_am VARCHAR(150) NOT NULL,
    value VARCHAR(50) NOT NULL,
    icon VARCHAR(100) DEFAULT 'fas fa-chart-bar',
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO stats (label_en, label_am, value, icon, sort_order) VALUES
('Years of Experience', 'የልምድ ዓመታት', '15+', 'fas fa-history', 1),
('Completed Projects', 'የተጠናቀቁ ፕሮጀክቶች', '120+', 'fas fa-check-circle', 2),
('Heavy Machinery', 'ከባድ ማሽነሪ', '45+', 'fas fa-truck', 3),
('Expert Engineers', 'ልምድ ያላቸው መሐንዲሶች', '60+', 'fas fa-hard-hat', 4);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(200) NOT NULL,
    title_am VARCHAR(200) NOT NULL,
    description_en TEXT,
    description_am TEXT,
    icon VARCHAR(100) DEFAULT 'fas fa-cogs',
    image_path VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO services (title_en, title_am, description_en, description_am, icon, sort_order) VALUES
('Road and Infrastructure Construction', 'የመንገድ እና መሠረተ ልማት ግንባታ', 'We design and construct asphalt roads, gravel roads, bridges, culverts, and drainage systems to international standards. Our road construction division has completed numerous projects across Amhara Region.', 'ዓለም አቀፍ ደረጃዎችን ተከትለን የአስፋልት መንገዶችን፣ ድልድዮችን እና የፍሳሽ ስርዓቶችን እንሠራለን።', 'fas fa-road', 1),
('Building Construction', 'ህንፃ ግንባታ', 'From residential homes to commercial buildings and institutional structures, our team delivers quality construction from foundation to finishing.', 'ከመኖሪያ ቤቶች እስከ ንግዳዊ ሕንፃዎች ድረስ ጥራት ያላቸው ሕንፃዎችን እናቀርባለን።', 'fas fa-building', 2),
('Earthworks and Site Preparation', 'የምድር ሥራ እና ቦታ ዝግጅት', 'Our earthworks division handles large-scale excavation, grading, compaction, embankment construction, and site leveling using modern heavy equipment.', 'የምድር ሥራ ክፍሉ ሰፊ ቁፋሮ፣ ደረጃ አሰጣጥ እና የቦታ ማስተካከል ሥራዎችን ያከናውናል።', 'fas fa-mountain', 3),
('Asphalt and Paving Works', 'አስፋልት እና ፓቪንግ ሥራዎች', 'We provide high-quality asphalt surfacing, road rehabilitation, and pavement works using modern paving equipment meeting Ethiopian Roads Authority standards.', 'ዘመናዊ መሣሪያዎችን በመጠቀም ከፍተኛ ጥራት ያለው አስፋልት ሽፋን እናቀርባለን።', 'fas fa-tape', 4),
('Drainage and Water Works', 'ፍሳሽ እና የውሃ ሥራዎች', 'We construct stormwater drainage systems, irrigation canals, water supply infrastructure, and sewerage systems with proper environmental compliance.', 'የዝናብ ውሃ ፍሳሽ ሥርዓቶች፣ የመስኖ ቦዮች እና የውሃ አቅርቦት መሠረተ ልማቶችን ይሠራሉ።', 'fas fa-water', 5),
('Machinery and Equipment Rental', 'ማሽነሪ እና መሳሪያ ኪራይ', 'We offer a wide range of heavy construction machinery for hire including graders, excavators, bulldozers, loaders, rollers, and dump trucks across Ethiopia.', 'ሰፊ የከባድ ማሽነሪ ለኪራይ ያቀርባሉ፡ ሞቴ፣ ቁፋሪ፣ ቡልዶዘር፣ ሎደር፣ ሮለርስ እና ዳምፕ መኪናዎችን ጨምሮ።', 'fas fa-truck-monster', 6);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(300) NOT NULL,
    title_am VARCHAR(300) NOT NULL,
    description_en TEXT,
    description_am TEXT,
    category ENUM('road','building','earthworks','drainage','asphalt','other') DEFAULT 'other',
    status ENUM('ongoing','completed') DEFAULT 'completed',
    client_en VARCHAR(200),
    client_am VARCHAR(200),
    location_en VARCHAR(300),
    location_am VARCHAR(300),
    gps_lat DECIMAL(10,7),
    gps_lng DECIMAL(10,7),
    start_date DATE,
    end_date DATE,
    cover_image VARCHAR(500),
    testimonial_en TEXT,
    testimonial_am TEXT,
    testimonial_author_en VARCHAR(200),
    testimonial_author_am VARCHAR(200),
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    caption_en VARCHAR(300),
    caption_am VARCHAR(300),
    sort_order INT DEFAULT 0,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_en VARCHAR(200) NOT NULL,
    name_am VARCHAR(200) NOT NULL,
    position_en VARCHAR(200),
    position_am VARCHAR(200),
    bio_en TEXT,
    bio_am TEXT,
    photo_path VARCHAR(500),
    linkedin_url VARCHAR(300) DEFAULT NULL,
    facebook_url VARCHAR(300) DEFAULT NULL,
    twitter_url VARCHAR(300) DEFAULT NULL,
    telegram_url VARCHAR(300) DEFAULT NULL,
    whatsapp_url VARCHAR(300) DEFAULT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    email VARCHAR(200) DEFAULT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO team (name_en, name_am, position_en, position_am, sort_order) VALUES
('General Manager', 'ጠቅላላ ሥራ አስኪያጅ', 'General Manager and Founder', 'ጠቅላላ ሥራ አስኪያጅ እና መስራች', 1),
('Chief Engineer', 'ዋና መሐንዲስ', 'Chief Civil Engineer', 'ዋና የሲቪል መሐንዲስ', 2),
('Project Manager', 'ፕሮጀክት ሥራ አስኪያጅ', 'Senior Project Manager', 'ከፍተኛ ፕሮጀክት ሥራ አስኪያጅ', 3),
('Finance Director', 'የፋይናንስ ዳይሬክተር', 'Finance and Administration Director', 'የፋይናንስ እና አስተዳደር ዳይሬክተር', 4);

CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(300) NOT NULL,
    title_am VARCHAR(300) NOT NULL,
    issuer_en VARCHAR(200),
    issuer_am VARCHAR(200),
    issue_date DATE,
    expiry_date DATE,
    file_path VARCHAR(500),
    image_path VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(400) NOT NULL,
    title_am VARCHAR(400) NOT NULL,
    description_en TEXT,
    description_am TEXT,
    category ENUM('procurement','supplier','subcontractor','other') DEFAULT 'other',
    deadline DATE,
    file_path VARCHAR(500),
    image_path VARCHAR(500) DEFAULT NULL,
    contact_en VARCHAR(300),
    contact_am VARCHAR(300),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(300) NOT NULL,
    title_am VARCHAR(300) NOT NULL,
    description_en TEXT,
    description_am TEXT,
    requirements_en TEXT,
    requirements_am TEXT,
    job_type ENUM('full-time','part-time','contract','daily') DEFAULT 'full-time',
    location_en VARCHAR(200),
    location_am VARCHAR(200),
    deadline DATE,
    contact_en VARCHAR(300),
    contact_am VARCHAR(300),
    image_path VARCHAR(500) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_en VARCHAR(200) NOT NULL,
    author_am VARCHAR(200) NOT NULL,
    position_en VARCHAR(200),
    position_am VARCHAR(200),
    content_en TEXT NOT NULL,
    content_am TEXT NOT NULL,
    photo_path VARCHAR(500),
    rating TINYINT DEFAULT 5,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(200),
    phone VARCHAR(50),
    company VARCHAR(200),
    project_type VARCHAR(100),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_name VARCHAR(300) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type ENUM('image','video') DEFAULT 'image',
    file_size INT,
    title_en VARCHAR(300),
    title_am VARCHAR(300),
    category VARCHAR(100) DEFAULT 'general',
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO settings (setting_key, setting_value_en, setting_value_am)
VALUES ('logo_path', '', '');

-- ── Ensure all default settings exist (safe re-run) ────────
INSERT IGNORE INTO settings (setting_key, setting_value_en, setting_value_am) VALUES
('about_vision_en',  'To be the most trusted and innovative construction company in Ethiopia, delivering world-class infrastructure that transforms communities.', 'ማህበረሰቦችን የሚለውጥ የዓለም ደረጃ መሠረተ ልማት አቅርቦት ላይ፣ በኢትዮጵያ ውስጥ እጅግ የሚታመን እና ፈጠራ ያለው የግንባታ ኩባንያ መሆን።'),
('about_mission_en', 'To provide high-quality, cost-effective engineering and construction services that enhance infrastructure development across Ethiopia, using modern technology and an experienced workforce.', 'ዘመናዊ ቴክኖሎጂ እና ልምድ ያለው የሰው ሃይልን በመጠቀም፣ በኢትዮጵያ ውስጥ ከፍተኛ ጥራት ያላቸው የምህንድስና እና የግንባታ አገልግሎቶችን ማቅረብ።'),
('about_profile_en', 'Menkorer Construction is a leading engineering and construction company based in Debre Markos, Ethiopia. Founded with a commitment to quality and timely delivery, we specialize in road construction, building construction, infrastructure development, and heavy machinery rental.', 'መንቆረር ኮንስትራክሽን በደብረ ማርቆስ፣ ኢትዮጵያ ውስጥ ቀዳሚ የምህንድስና እና የግንባታ ኩባንያ ነው።'),
('site_name_en',     'Menkorer Construction', 'መንቆረር ኮንስትራክሽን'),
('tagline_en',       'Building the Future of Ethiopia', 'የኢትዮጵያን ወደፊት እየገነባን'),
('address_en',       'Debre Markos, East Gojjam, Amhara Region, Ethiopia', 'ደብረ ማርቆስ፣ ምስራቅ ጎጃም፣ አማራ ክልል፣ ኢትዮጵያ'),
('phone1',           '+251 918 000 000', '+251 918 000 000'),
('phone2',           '+251 911 000 000', '+251 911 000 000'),
('email',            'info@menkorer.com', 'info@menkorer.com'),
('map_lat',          '10.3333', '10.3333'),
('map_lng',          '37.7333', '37.7333'),
('facebook_url',     '#', '#'),
('linkedin_url',     '#', '#'),
('youtube_url',      '#', '#'),
('footer_text_en',   '© 2025 Menkorer Construction. All Rights Reserved.', '© 2025 መንቆረር ኮንስትራክሽን። መብቱ በህግ የተጠበቀ ነው።'),
('logo_path',        '', '');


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

INSERT IGNORE INTO `partners`
  (`id`,`name_en`,`name_am`,`description_en`,`description_am`,`website_url`,`sort_order`,`is_active`)
VALUES
(1,'Amhara Roads Authority','የአማራ መንገዶች ባለሥልጣን',
 'Our primary road construction client. We have delivered multiple road projects across Amhara Region.',
 'ዋናው የመንገድ ግንባታ ደንበኛችን። በአማራ ክልል ብዙ ፕሮጀክቶች አቅርበናል።',
 'https://ara.gov.et',1,1),
(2,'Debre Markos University','ደብረ ማርቆስ ዩኒቨርሲቲ',
 'Long-term institutional partnership for staff housing and campus infrastructure development.',
 'ለሠራተኞች መኖሪያ እና ካምፓስ መሠረተ ልማት ልማት ረዥም ጊዜ ተቋማዊ አጋርነት።',
 'https://dmu.edu.et',2,1),
(3,'Amhara Agricultural Bureau','የአማራ ክልል ግብርና ቢሮ',
 'Partnership in irrigation infrastructure including canals and water distribution networks.',
 'የሰርጓጅ መሠረተ ልማት አጋርነት፣ ቦዮችን እና የውሃ ስርጭት አውታሮችን ጨምሮ።',
 NULL,3,1);

-- ── Missing social + about settings (self-contained) ────────
INSERT IGNORE INTO settings (setting_key, setting_value_en, setting_value_am) VALUES
('telegram_url',    '#', '#'),
('tiktok_url',      '#', '#'),
('instagram_url',   '#', '#'),
('twitter_url',     '#', '#'),
('whatsapp_number', '#', '#'),
('about_image',     'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80',
                    'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80');

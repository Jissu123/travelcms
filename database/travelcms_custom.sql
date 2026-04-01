-- TravelCMS Custom Tables (optional import)
-- Better: use php artisan migrate && php artisan db:seed

CREATE TABLE IF NOT EXISTS site_settings (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  brand_name VARCHAR(120) NULL,
  logo_path VARCHAR(240) NULL,
  favicon_path VARCHAR(240) NULL,
  primary_color VARCHAR(20) NULL,
  accent_color VARCHAR(20) NULL,
  currency VARCHAR(10) NOT NULL DEFAULT 'INR',
  language VARCHAR(10) NOT NULL DEFAULT 'en',
  contact_phone VARCHAR(40) NULL,
  contact_email VARCHAR(180) NULL,
  contact_address VARCHAR(240) NULL,
  social_facebook VARCHAR(240) NULL,
  social_instagram VARCHAR(240) NULL,
  social_youtube VARCHAR(240) NULL,
  social_twitter VARCHAR(240) NULL,
  footer_about VARCHAR(600) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS seo_settings (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  meta_title VARCHAR(180) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(400) NULL,
  og_title VARCHAR(180) NULL,
  og_description VARCHAR(320) NULL,
  og_image_path VARCHAR(240) NULL,
  twitter_handle VARCHAR(80) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS page_seos (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  page_key VARCHAR(140) NOT NULL,
  page_url VARCHAR(240) NULL,
  meta_title VARCHAR(180) NULL,
  meta_description VARCHAR(320) NULL,
  meta_keywords VARCHAR(400) NULL,
  og_title VARCHAR(180) NULL,
  og_description VARCHAR(320) NULL,
  og_image_path VARCHAR(240) NULL,
  canonical_url VARCHAR(240) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY idx_page_key_active(page_key,is_active)
);

CREATE TABLE IF NOT EXISTS home_sections (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  `key` VARCHAR(60) NOT NULL UNIQUE,
  kicker VARCHAR(120) NULL,
  title VARCHAR(180) NULL,
  subtitle VARCHAR(220) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS home_sliders (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(180) NOT NULL,
  subtitle VARCHAR(220) NULL,
  image_path VARCHAR(240) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS why_choose_items (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(120) NOT NULL,
  icon VARCHAR(60) NOT NULL DEFAULT 'bi-stars',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS destinations (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(140) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  category ENUM('domestic','international') NOT NULL DEFAULT 'domestic',
  starting_price DECIMAL(12,2) NULL,
  image_path VARCHAR(240) NULL,
  short_desc VARCHAR(300) NULL,
  long_desc TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY idx_cat_active(category,is_active)
);

CREATE TABLE IF NOT EXISTS packages (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  destination_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(220) NOT NULL UNIQUE,
  duration_days INT NOT NULL DEFAULT 1,
  duration_nights INT NOT NULL DEFAULT 1,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  currency VARCHAR(10) NOT NULL DEFAULT 'INR',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  popular TINYINT(1) NOT NULL DEFAULT 0,
  image_path VARCHAR(240) NULL,
  inclusions LONGTEXT NULL,
  exclusions LONGTEXT NULL,
  itinerary LONGTEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY idx_flags(popular,featured,is_active)
);

CREATE TABLE IF NOT EXISTS testimonials (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  photo_path VARCHAR(240) NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  review VARCHAR(1200) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS enquiries (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NULL,
  phone VARCHAR(40) NOT NULL,
  message VARCHAR(2000) NULL,
  source VARCHAR(40) NOT NULL DEFAULT 'contact',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS bookings (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  booking_ref VARCHAR(60) NOT NULL UNIQUE,
  customer_name VARCHAR(120) NULL,
  customer_phone VARCHAR(40) NULL,
  service_type VARCHAR(30) NOT NULL DEFAULT 'package',
  status VARCHAR(30) NOT NULL DEFAULT 'new',
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS robots_settings (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  content TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

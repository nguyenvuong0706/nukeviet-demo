<?php
if (!defined('NV_IS_FILE_MODULES')) exit('Stop!!!');

$sql_drop_module = [];

/* ----- DROP theo thứ tự an toàn + tắt FK ----- */
$sql_drop_module[] = "SET FOREIGN_KEY_CHECKS=0";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_doctors";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinic_services";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_owners";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_images";
$sql_drop_module[] = "SET FOREIGN_KEY_CHECKS=1";

$sql_create_module = $sql_drop_module;

/* ----- Tắt FK trong lúc tạo/seed ----- */
$sql_create_module[] = "SET FOREIGN_KEY_CHECKS=0";

/* IMAGES */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_images (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  type VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Kiểu đối tượng (clinic, service, doctor, ...)',
  item_id INT(11) UNSIGNED NOT NULL COMMENT 'ID đối tượng liên kết',
  image VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Đường dẫn file hoặc URL',
  caption VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Chú thích ảnh (nếu có)',
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Thứ tự sắp xếp',
  is_main TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 COMMENT '1 = ảnh chính, 0 = ảnh phụ',
  added_time INT(11) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Thời gian thêm (timestamp)',
  PRIMARY KEY (id),
  KEY type_item (type, item_id),
  KEY is_main (is_main),
  KEY weight (weight)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lưu hình ảnh cho mọi đối tượng (chi nhánh, dịch vụ, doctor, ...)'";

/* PROVINCE */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province (
  id MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'Tên tỉnh/TP',
  alias VARCHAR(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  num_clinics INT(11) UNSIGNED NOT NULL DEFAULT 0,
  last_time INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias),
  KEY last_time (last_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

/* TIMESLOTS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  slot_minutes SMALLINT(6) UNSIGNED NOT NULL,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY slot_minutes (slot_minutes),
  KEY status (status),
  KEY weight (weight)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='List of slot minute steps'";

/* ClinicS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  address VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  open_hour TINYINT(4) UNSIGNED NOT NULL DEFAULT 8,
  close_hour TINYINT(4) UNSIGNED NOT NULL DEFAULT 21,
  slot_minutes SMALLINT(6) UNSIGNED NOT NULL DEFAULT 30,
  id_province MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY name (name),
  KEY id_province (id_province)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh sách chi nhánh'";

/* SERVICES */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  price INT(11) UNSIGNED NOT NULL DEFAULT 0,
  duration_min SMALLINT(6) UNSIGNED NOT NULL DEFAULT 30,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY name (name),
  KEY price (price),
  KEY status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh mục dịch vụ'";

/* Clinic_SERVICES (KHÔNG FK inline để tránh lỗi thứ tự) */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinic_services (
  clinic_id INT(11) UNSIGNED NOT NULL,
  service_id  INT(11) UNSIGNED NOT NULL,
  PRIMARY KEY (clinic_id, service_id),
  KEY service_id (service_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Liên kết chi nhánh - dịch vụ'";

/* DoctorS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_doctors (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  clinic_id INT(11) UNSIGNED NOT NULL,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  skill_level ENUM('junior','senior','master') NOT NULL DEFAULT 'junior',
  is_active TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY clinic_id (clinic_id),
  KEY name (name),
  KEY is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh sách bác sĩ'";

/* ownerS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_owners (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  full_name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  phone VARCHAR(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  email VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY phone (phone),
  KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Khách hàng'";

/* APPOINTMENTS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments (
  id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  owner_name VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  clinic_id INT(11) UNSIGNED NOT NULL,
  service_id INT(11) UNSIGNED NOT NULL,
  doctor_id INT(11) UNSIGNED NOT NULL,
  owner_id INT(11) UNSIGNED NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  end_time TIME NOT NULL,
  date_time INT(11) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=Booked,1=Done,2=Cancelled',
  note VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY clinic_id (clinic_id),
  KEY service_id (service_id),
  KEY doctor_id (doctor_id),
  KEY owner_id (owner_id),
  KEY date (date),
  KEY status (status),
  UNIQUE KEY uniq_doctor_start (doctor_id, date, time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lịch hẹn'";

/* ====== SEED ====== */

/* Province */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province
(id, title, alias, weight, status, num_clinics, last_time) VALUES
(1,'Ho Chi Minh City','ho-chi-minh',1,1,3,UNIX_TIMESTAMP()),
(2,'Ha Noi City','ha-noi',2,1,2,UNIX_TIMESTAMP()),
(3,'Da Nang City','da-nang',3,1,1,UNIX_TIMESTAMP())";

/* Timeslots */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots
(weight, slot_minutes, status) VALUES
(1,5,1),(2,10,1),(3,15,1),(4,20,1),(5,30,1),(6,45,1),(7,60,1)";

/* Clinics */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics
(weight, name, address, open_hour, close_hour, slot_minutes, id_province, status) VALUES
(1,'Happy Paws Vet Clinic','12 Nguyen Trai, Q1',8,21,30,1,1),
(2,'PetCare Center','45 Tran Hung Dao, Q5',9,22,30,1,1),
(3,'Hanoi Animal Hospital','78 Pho Hue, Hai Ba Trung',8,20,30,2,1),
(4,'Da Nang Pet Clinic','25 Tran Phu, Hai Chau',9,19,20,3,1),
(5,'Sunshine Vet Clinic','100 Le Loi, Q3',8,21,30,1,1),
(6,'Greenfield Animal Care','200 Nguyen Van Cu, Long Xuyen',9,18,30,1,1)";

/* Services */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services
(name, price, duration_min, status) VALUES
('General Check-up',150000,30,1),
('Vaccination',200000,20,1),
('Dental Cleaning',300000,45,1),
('Surgery Consultation',500000,60,1),
('Grooming',250000,40,1)";

/* Clinic-Services */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinic_services
(clinic_id, service_id) VALUES
(1,1),(1,2),(1,3),
(2,2),(2,4),(2,5),
(3,1),(3,5),
(4,1),(4,2),
(5,1),(5,3),
(6,1),(6,4)";

/* Owners */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_owners
(full_name, phone, email) VALUES
('Nguyen Minh Anh','0909000111','anh.nguyen@example.com'),
('Tran Thuy Linh','0902333444','linh.tran@example.com'),
('Pham Quoc Huy','0911777888','huy.pham@example.com'),
('Le Hoang','0933555666','hoang.le@example.com')";

/* Doctors */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_doctors
(weight, clinic_id, name, skill_level, is_active) VALUES
(1,1,'Dr. Thao Nguyen','senior',1),
(2,1,'Dr. Lan Huong','junior',1),
(3,2,'Dr. Duc Long','master',1),
(4,3,'Dr. Ha Mi','senior',1),
(5,4,'Dr. Tuan Vo','junior',1),
(6,5,'Dr. Minh Chau','master',1),
(7,6,'Dr. Bao Lam','senior',1)";

/* Appointments */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments
(customer_id, clinic_id, service_id, doctor_id, date, time, end_time, status, note, date_time) VALUES
(1,1,1,1,'2025-10-05','10:00:00','10:30:00',0,'General check-up for Milo',UNIX_TIMESTAMP('2025-10-05 10:00:00')),
(2,1,2,2,'2025-10-05','11:00:00','11:20:00',1,'Vaccination completed',UNIX_TIMESTAMP('2025-10-05 11:00:00')),
(3,3,3,4,'2025-10-06','10:00:00','10:45:00',0,'Dental cleaning for Bobby',UNIX_TIMESTAMP('2025-10-06 10:00:00')),
(4,4,1,5,'2025-10-07','09:00:00','09:30:00',0,'General check-up for Kitty',UNIX_TIMESTAMP('2025-10-07 09:00:00'))";

/* ====== FOREIGN KEYS (đặt SAU khi create + seed) ====== */

/* clinics -> province */
$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics
  ADD CONSTRAINT fk_clinics_province
  FOREIGN KEY (id_province)
  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province (id)
  ON UPDATE CASCADE ON DELETE RESTRICT";

/* doctors -> clinics */
$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_doctors
  ADD CONSTRAINT fk_doctors_clinic
  FOREIGN KEY (clinic_id)
  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics (id)
  ON UPDATE CASCADE ON DELETE RESTRICT";

/* clinic_services -> clinics & services */
$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinic_services
  ADD CONSTRAINT fk_locsvc_clinic
    FOREIGN KEY (clinic_id)
    REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  ADD CONSTRAINT fk_locsvc_service
    FOREIGN KEY (service_id)
    REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services (id)
    ON UPDATE CASCADE ON DELETE CASCADE";

/* appointments -> clinics/services/doctors/owners */
$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments
  ADD CONSTRAINT fk_appt_clinic
    FOREIGN KEY (clinic_id) REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_clinics (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_service
    FOREIGN KEY (service_id)  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_doctor
    FOREIGN KEY (doctor_id)  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_doctors (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_owner
    FOREIGN KEY (owner_id) REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_owners (id)
      ON UPDATE CASCADE ON DELETE RESTRICT";

/* Bật lại FK check */
$sql_create_module[] = "SET FOREIGN_KEY_CHECKS=1";

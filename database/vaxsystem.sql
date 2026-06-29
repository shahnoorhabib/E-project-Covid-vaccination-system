-- =====================================================================
-- VAXSYSTEM — UNIFIED DATABASE
-- Combines: vaccination_db, vacciportal, hospital_panel, hospital_system
-- One single database used by ALL panels:
--   - covid_admin   (staff/admin dashboard)
--   - hospital_panel (hospital/doctor/vaccine inventory management)
--   - VacciPortal    (public patient-facing portal)
-- =====================================================================
-- phpMyAdmin / MySQL 5.7+ compatible
-- Import this single file to set up the entire system.
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ---------------------------------------------------------------------
-- Create database
-- ---------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `vaccinationsystem` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vaccinationsystem`;

-- =====================================================================
-- TABLE: users
-- Unified login table for every panel (admin / hospital / doctor /
-- nurse / receptionist / patient). Replaces vacciportal.users,
-- hospital_system.users and vaccination_db.users.
-- =====================================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','hospital','doctor','nurse','receptionist','patient') NOT NULL DEFAULT 'patient',
  `hospital_id` INT DEFAULT NULL COMMENT 'set when role = hospital/doctor staff account',
  `patient_id` INT DEFAULT NULL COMMENT 'set when role = patient, links to patients table',
  `active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`),
  KEY `hospital_id` (`hospital_id`),
  KEY `patient_id` (`patient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Passwords below = "password123" hashed with PASSWORD_DEFAULT (bcrypt)
INSERT INTO `users` (`id`,`fullname`,`email`,`phone`,`password`,`role`,`hospital_id`,`patient_id`,`active`) VALUES
(1,'System Admin','admin@vaxsystem.pk','03000000001','$2y$10$92IXUNpkjO0rOQ5byMi.YeYudL8jK6w3Wq6IqU/g1jR1HSh.fGqW.', 'admin', NULL, NULL, 1),
(2,'Dr. Aisha Khan','admin@vacciportal.pk','03000000002','$2y$10$92IXUNpkjO0rOQ5byMi.YeYudL8jK6w3Wq6IqU/g1jR1HSh.fGqW.', 'doctor', 1, NULL, 1),
(3,'Aga Khan University Hospital','info@aku.edu','03000000003','$2y$10$92IXUNpkjO0rOQ5byMi.YeYudL8jK6w3Wq6IqU/g1jR1HSh.fGqW.', 'hospital', 1, NULL, 1),
(4,'Fatima Zahra','fatima.zahra@email.com','03001234567','$2y$10$92IXUNpkjO0rOQ5byMi.YeYudL8jK6w3Wq6IqU/g1jR1HSh.fGqW.', 'patient', NULL, 1, 1);

-- =====================================================================
-- TABLE: hospitals
-- From hospital_panel.hospitals
-- =====================================================================
DROP TABLE IF EXISTS `hospitals`;
CREATE TABLE `hospitals` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` TEXT NOT NULL,
  `city` VARCHAR(100) NOT NULL,
  `country` VARCHAR(100) NOT NULL DEFAULT 'Pakistan',
  `website` VARCHAR(200) DEFAULT NULL,
  `type` ENUM('Government','Private','Semi-Government') NOT NULL,
  `beds` INT DEFAULT 0,
  `established_year` YEAR DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `description` TEXT,
  `status` ENUM('Active','Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Passwords are bcrypt-hashed with password_hash() / PASSWORD_DEFAULT,
-- matching hospital_panel/login.php's password_verify() check.
-- Plain-text login passwords for each hospital (use these to log in
-- at hospital_panel/login.php with the hospital's email above):
--   info@aku.edu                  -> AKU@2026
--   info@shaukatkhanum.org.pk     -> Shaukat@2026
--   info@indushospital.org.pk     -> Indus@2026
--   services@shl.gop.pk           -> Services@2026
--   contact@lnh.edu.pk            -> Liaquat@2026
INSERT INTO `hospitals` (`id`,`name`,`email`,`password`,`phone`,`address`,`city`,`country`,`website`,`type`,`beds`,`established_year`,`logo`,`description`,`status`) VALUES
(1,'Aga Khan University Hospital','info@aku.edu','$2y$10$p7TD35S9wScMDQ6UFRvrRe06JXXzOc1.Ih3Z1aSTGFmD48.ViRzq6','+92-21-3486-1234','Stadium Road, Karachi 74800','Karachi','Pakistan','www.aku.edu','Private',700,'1985',NULL,'Aga Khan University Hospital is a private, not-for-profit teaching hospital in Karachi. It is one of the top hospitals in Pakistan, affiliated with the Aga Khan University, offering world-class medical care and advanced diagnostic services.','Active'),
(2,'Shaukat Khanum Memorial Cancer Hospital','info@shaukatkhanum.org.pk','$2y$10$Q8aMXIILZAz93tZEL5GKzu4cgRi3lfZXoZbu7y.3y.wDKf4HeyS9.','+92-42-3576-1000','7-A Block R-3, M.A. Johar Town, Lahore','Lahore','Pakistan','www.shaukatkhanum.org.pk','Semi-Government',195,'1994',NULL,'Shaukat Khanum Memorial Cancer Hospital & Research Centre is a charitable cancer hospital in Pakistan founded by Imran Khan. It provides cancer treatment to all patients regardless of their ability to pay.','Active'),
(3,'Indus Hospital','info@indushospital.org.pk','$2y$10$y0mLYRM5Rq21UO/uGeqvT.noBiJNfIczvAaZK71rB1Z95srai.pu6','+92-21-3511-7191','Korangi Crossing, Karachi 74900','Karachi','Pakistan','www.indushospital.org.pk','Private',150,'2007',NULL,'The Indus Hospital is a non-profit hospital providing completely free healthcare services to the poor.','Active'),
(4,'Services Hospital Lahore','services@shl.gop.pk','$2y$10$6ny4MIR4ZcmuGIuyX07CuOq1zaL12ZkcboFT4deu67UZ65bMIIYA.','+92-42-9921-1574','Jail Road, Lahore','Lahore','Pakistan','www.serviceshospital.com.pk','Government',1800,'1960',NULL,'Services Hospital is one of the largest government hospitals in Pakistan, affiliated with SIMS.','Active'),
(5,'Liaquat National Hospital','contact@lnh.edu.pk','$2y$10$k2uJjoEpk8HiK2IUly0c5.Mnk4f1WZpiK7R7Fba4xIINhWze.m/2.','+92-21-3411-5131','National Stadium Road, Karachi 74800','Karachi','Pakistan','www.lnh.edu.pk','Private',600,'1958',NULL,'Liaquat National Hospital is one of the oldest and most respected private hospitals in Pakistan.','Active');

-- =====================================================================
-- TABLE: doctors
-- From hospital_panel.doctors
-- =====================================================================
DROP TABLE IF EXISTS `doctors`;
CREATE TABLE `doctors` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `hospital_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `specialization` VARCHAR(150) NOT NULL,
  `qualification` VARCHAR(200) NOT NULL,
  `experience_years` INT DEFAULT 0,
  `gender` ENUM('Male','Female','Other') NOT NULL,
  `status` ENUM('Active','Inactive','On Leave') DEFAULT 'Active',
  `joining_date` DATE DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `hospital_id` (`hospital_id`),
  CONSTRAINT `fk_doctors_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctors` (`id`,`hospital_id`,`name`,`email`,`phone`,`specialization`,`qualification`,`experience_years`,`gender`,`status`,`joining_date`) VALUES
(1,1,'Dr. Aisha Malik','aisha.malik@aku.edu','+92-300-1234567','Cardiology','MBBS, FCPS (Cardiology), Fellowship USA',18,'Female','Active','2006-03-15'),
(2,1,'Dr. Tariq Hussain','tariq.hussain@aku.edu','+92-333-9876543','Oncology','MBBS, FCPS (Oncology), MD USA',22,'Male','Active','2002-07-01'),
(3,1,'Dr. Sana Rehman','sana.rehman@aku.edu','+92-321-5554433','Pediatrics','MBBS, FCPS (Pediatrics)',12,'Female','Active','2012-01-10'),
(4,1,'Dr. Bilal Ahmed','bilal.ahmed@aku.edu','+92-311-2223344','Neurology','MBBS, MRCP (UK), Neurology Fellowship',15,'Male','Active','2009-05-20'),
(5,2,'Dr. Fatima Zahra','fatima.zahra@skm.org.pk','+92-300-7778899','Surgical Oncology','MBBS, FRCS, Fellowship Oncology Surgery',20,'Female','Active','2004-02-14'),
(6,2,'Dr. Usman Khalid','usman.khalid@skm.org.pk','+92-333-1112233','Radiation Oncology','MBBS, FRCR UK, MSc Radiation',16,'Male','Active','2008-09-01'),
(7,2,'Dr. Nadia Islam','nadia.islam@skm.org.pk','+92-321-6667788','Hematology','MBBS, FCPS (Hematology)',11,'Female','Active','2013-04-15'),
(8,3,'Dr. Kamran Shah','kamran.shah@indushospital.org.pk','+92-300-4445566','Emergency Medicine','MBBS, FCEM UK',14,'Male','Active','2010-06-01'),
(9,3,'Dr. Zara Siddiqui','zara.siddiqui@indushospital.org.pk','+92-333-3334455','General Surgery','MBBS, FCPS (Surgery)',9,'Female','Active','2015-08-20'),
(10,4,'Dr. Muhammad Asif','m.asif@serviceshospital.com.pk','+92-300-8889900','Orthopedics','MBBS, FCPS (Ortho), Fellowship Germany',25,'Male','Active','1999-01-05'),
(11,4,'Dr. Rukhsana Bibi','rukhsana.bibi@serviceshospital.com.pk','+92-321-0001122','Gynecology','MBBS, FCPS (Gynecology)',19,'Female','Active','2005-11-30'),
(12,4,'Dr. Sajjad Ali','sajjad.ali@serviceshospital.com.pk','+92-311-5566778','Psychiatry','MBBS, MRCPsych UK',13,'Male','Active','2011-03-22'),
(13,5,'Dr. Hira Baig','hira.baig@lnh.edu.pk','+92-300-2223344','Dermatology','MBBS, FCPS (Dermatology)',10,'Female','Active','2014-07-15'),
(14,5,'Dr. Faisal Qureshi','faisal.qureshi@lnh.edu.pk','+92-333-7778890','Cardiothoracic Surgery','MBBS, FRCS, CT Surgery Fellowship',21,'Male','Active','2003-05-01'),
(15,5,'Dr. Samina Noor','samina.noor@lnh.edu.pk','+92-321-4445566','Endocrinology','MBBS, FCPS (Medicine), Fellowship Endo',17,'Female','Active','2007-09-10'),
(16,1,'Dr. Imran Ali','imran.ali@aku.edu','+92-300-5556677','Immunology / Vaccination','MBBS, FCPS (Immunology)',13,'Male','Active','2011-02-10'),
(17,2,'Dr. Sara Waqas','sara.waqas@skm.org.pk','+92-321-6667799','Medical Oncology','MBBS, FCPS (Medicine), Fellowship Oncology',14,'Female','Active','2010-10-05'),
(18,3,'Dr. Zafar Iqbal','zafar.iqbal@indushospital.org.pk','+92-333-7778811','Family Medicine / Immunization','MBBS, FCPS (Family Medicine)',16,'Male','Active','2008-04-18'),
(19,4,'Dr. Nida Farooq','nida.farooq@serviceshospital.com.pk','+92-311-8889922','Pediatrics','MBBS, FCPS (Pediatrics)',8,'Female','Active','2017-09-01'),
(20,5,'Dr. Waqas Mehmood','waqas.mehmood@lnh.edu.pk','+92-300-9990033','Internal Medicine','MBBS, FCPS (Medicine)',12,'Male','Active','2013-06-12');

-- =====================================================================
-- TABLE: services
-- From hospital_panel.services
-- =====================================================================
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `hospital_id` INT NOT NULL,
  `service_name` VARCHAR(150) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) DEFAULT NULL,
  `availability` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('Active','Inactive') DEFAULT 'Active',
  PRIMARY KEY (`id`),
  KEY `hospital_id` (`hospital_id`),
  CONSTRAINT `fk_services_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`id`,`hospital_id`,`service_name`,`category`,`description`,`price`,`availability`,`status`) VALUES
(1,1,'24/7 Emergency Care','Emergency','Round-the-clock emergency services with trauma unit',NULL,'24 Hours','Active'),
(2,1,'Advanced Cardiac Surgery','Surgery','Open heart, bypass, and valve replacement surgeries',350000.00,'Mon–Sat','Active'),
(3,1,'MRI & CT Scan','Diagnostics','High-resolution imaging services',8000.00,'Mon–Sat 8am–8pm','Active'),
(4,1,'ICU / CCU','Critical Care','Intensive care with specialist monitoring',NULL,'24 Hours','Active'),
(5,2,'Cancer Screening','Oncology','Full cancer screening packages including blood work',15000.00,'Mon–Fri','Active'),
(6,2,'Chemotherapy','Oncology','Inpatient and outpatient chemotherapy sessions',NULL,'Mon–Sat','Active'),
(7,2,'Radiation Therapy','Oncology','Linear accelerator radiotherapy',NULL,'Mon–Fri','Active'),
(8,3,'Free OPD Clinic','General','Free outpatient consultations for all patients',0.00,'Mon–Sat 8am–2pm','Active'),
(9,3,'Pediatric Care','Pediatrics','Child health and immunization services',0.00,'Mon–Sat','Active'),
(10,3,'Blood Bank','Diagnostics','24/7 blood bank with rare group availability',0.00,'24 Hours','Active'),
(11,4,'Orthopedic Surgery','Surgery','Joint replacement, fracture, and spine surgeries',200000.00,'Mon–Fri','Active'),
(12,4,'Maternity & Gynecology','Gynecology','Prenatal care, delivery, and postnatal services',25000.00,'24 Hours','Active'),
(13,4,'Renal Dialysis','Nephrology','Hemodialysis and peritoneal dialysis',4500.00,'Mon–Sat','Active'),
(14,5,'Cardiac Catheterization','Cardiology','Coronary angiography and angioplasty',180000.00,'Mon–Sat','Active'),
(15,5,'Skin & Laser Clinic','Dermatology','Medical dermatology and aesthetic laser treatments',5000.00,'Mon–Sat','Active'),
(16,5,'Endoscopy Unit','Gastroenterology','Upper GI endoscopy and colonoscopy',12000.00,'Mon–Fri','Active');

-- =====================================================================
-- TABLE: vaccines
-- Merged design: hospital-stock columns (hospital_panel.vaccines) PLUS
-- the generic catalog columns vacciportal/VacciPortal pages expect
-- (name, type, doses_required, efficacy) so every panel can query the
-- exact same table.
-- =====================================================================
DROP TABLE IF EXISTS `vaccines`;
CREATE TABLE `vaccines` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `hospital_id` INT DEFAULT NULL COMMENT 'NULL = generic catalog entry not tied to one hospital',
  `name` VARCHAR(150) NOT NULL COMMENT 'short display name, e.g. Pfizer-BioNTech',
  `vaccine_name` VARCHAR(150) NOT NULL COMMENT 'full name, e.g. Pfizer-BioNTech (Comirnaty)',
  `manufacturer` VARCHAR(150) NOT NULL,
  `type` VARCHAR(50) DEFAULT NULL COMMENT 'mRNA / Viral Vector / Inactivated',
  `disease_target` VARCHAR(200) NOT NULL DEFAULT 'COVID-19',
  `doses_required` TINYINT DEFAULT 2,
  `efficacy` DECIMAL(5,2) DEFAULT NULL,
  `available_stock` INT DEFAULT 0,
  `price_per_dose` DECIMAL(10,2) DEFAULT 0.00,
  `age_group` VARCHAR(100) DEFAULT NULL,
  `storage_temp` VARCHAR(50) DEFAULT NULL,
  `status` ENUM('Available','Out of Stock','Coming Soon') DEFAULT 'Available',
  `expiry_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `hospital_id` (`hospital_id`),
  CONSTRAINT `fk_vaccines_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vaccines` (`id`,`hospital_id`,`name`,`vaccine_name`,`manufacturer`,`type`,`disease_target`,`doses_required`,`efficacy`,`available_stock`,`price_per_dose`,`age_group`,`storage_temp`,`status`,`expiry_date`) VALUES
(1,1,'Pfizer-BioNTech','Pfizer-BioNTech (Comirnaty)','Pfizer','mRNA','COVID-19',2,95.00,500,2500.00,'12 years and above','-70°C to -80°C','Available','2026-12-01'),
(2,1,'Moderna','Moderna (Spikevax)','Moderna','mRNA','COVID-19',2,94.10,300,2800.00,'18 years and above','-20°C','Available','2026-09-15'),
(3,1,'Hepatitis B Vaccine','Hepatitis B Vaccine','GlaxoSmithKline',NULL,'Hepatitis B',3,NULL,800,1200.00,'All Ages','2°C to 8°C','Available','2026-08-30'),
(4,1,'MMR Vaccine','MMR Vaccine','Serum Institute',NULL,'Measles, Mumps, Rubella',2,NULL,600,900.00,'Children 12–15 months','2°C to 8°C','Available','2026-11-20'),
(5,1,'Influenza Vaccine','Influenza Vaccine','Sanofi Pasteur',NULL,'Influenza',1,NULL,400,1500.00,'6 months and above','2°C to 8°C','Available','2026-05-10'),
(6,2,'Sinopharm','Sinopharm (BBIBP-CorV)','Sinopharm','Inactivated','COVID-19',2,79.34,200,1800.00,'18 years and above','2°C to 8°C','Available','2026-10-01'),
(7,2,'AstraZeneca','AstraZeneca (Vaxzevria)','AstraZeneca','Viral Vector','COVID-19',2,82.40,0,2000.00,'18 years and above','2°C to 8°C','Out of Stock','2026-07-15'),
(8,2,'Typhoid Conjugate Vaccine','Typhoid Conjugate Vaccine','GSK',NULL,'Typhoid',1,NULL,350,800.00,'6 months and above','2°C to 8°C','Available','2026-12-10'),
(9,2,'Meningococcal Vaccine','Meningococcal Vaccine','Pfizer',NULL,'Meningitis',1,NULL,150,2200.00,'2 months–55 years','2°C to 8°C','Available','2026-09-05'),
(10,3,'CanSino','CanSino (Convidecia)','CanSino Biologics','Viral Vector','COVID-19',1,NULL,180,1600.00,'18 years and above','2°C to 8°C','Available','2026-08-20'),
(11,3,'Polio (IPV)','Polio (IPV)','UNICEF Supply',NULL,'Poliomyelitis',4,NULL,1200,0.00,'Under 5 years','2°C to 8°C','Available','2026-11-30'),
(12,3,'BCG Vaccine','BCG Vaccine','Government of Pakistan',NULL,'Tuberculosis',1,NULL,2000,0.00,'Newborns','2°C to 8°C','Available','2026-07-01'),
(13,3,'Pneumococcal Vaccine','Pneumococcal Vaccine','Pfizer',NULL,'Pneumonia',3,NULL,300,2500.00,'Under 2 years / 65+','2°C to 8°C','Available','2026-10-15'),
(14,4,'Sputnik V','Sputnik V','Gamaleya Institute','Viral Vector','COVID-19',2,NULL,100,1900.00,'18 years and above','2°C to 8°C','Available','2026-09-25'),
(15,4,'DPT Vaccine','DPT Vaccine','Government of Pakistan',NULL,'Diphtheria, Pertussis, Tetanus',5,NULL,3000,0.00,'Infants','2°C to 8°C','Available','2026-12-20'),
(16,4,'HPV Vaccine','HPV Vaccine (Gardasil)','Merck',NULL,'Human Papillomavirus',3,NULL,200,6000.00,'Girls 9–14 years','2°C to 8°C','Available','2026-08-10'),
(17,4,'Varicella Vaccine','Varicella Vaccine','GSK',NULL,'Chickenpox',2,NULL,250,3000.00,'12–15 months','2°C to 8°C','Available','2026-11-05'),
(18,5,'Johnson & Johnson','Johnson & Johnson (Janssen)','Janssen','Viral Vector','COVID-19',1,72.00,120,2100.00,'18 years and above','2°C to 8°C','Available','2026-09-30'),
(19,5,'Rabies Vaccine','Rabies Vaccine','Sanofi Pasteur',NULL,'Rabies',5,NULL,80,4500.00,'All Ages (post-exposure)','2°C to 8°C','Available','2026-10-20'),
(20,5,'Yellow Fever Vaccine','Yellow Fever Vaccine','Sanofi Pasteur',NULL,'Yellow Fever',1,NULL,60,3500.00,'9 months and above','2°C to 8°C','Available','2026-07-30'),
(21,5,'Hepatitis A Vaccine','Hepatitis A Vaccine','GlaxoSmithKline',NULL,'Hepatitis A',2,NULL,300,2800.00,'1 year and above','2°C to 8°C','Available','2026-12-15'),
(22,NULL,'Sinovac','Sinovac','Sinovac Biotech','Inactivated','COVID-19',2,78.10,150,1800.00,'18 years and above','2°C to 8°C','Available','2026-10-30'),
(23,1,'COVID-19 Booster (Bivalent)','Pfizer-BioNTech Bivalent Booster','Pfizer','mRNA','COVID-19',1,93.50,250,2600.00,'12 years and above','-70°C to -80°C','Available','2026-11-15'),
(24,2,'Tetanus Toxoid Vaccine','Tetanus Toxoid (TT) Vaccine','Government of Pakistan',NULL,'Tetanus',1,NULL,400,300.00,'All Ages','2°C to 8°C','Available','2026-09-20'),
(25,3,'Rotavirus Vaccine','Rotavirus Vaccine (Oral)','GSK',NULL,'Rotavirus Diarrhea',2,NULL,500,1100.00,'Infants 6–24 weeks','2°C to 8°C','Available','2026-10-05'),
(26,4,'Hib Vaccine','Haemophilus Influenzae Type b (Hib) Vaccine','Sanofi Pasteur',NULL,'Hib Meningitis/Pneumonia',3,NULL,600,950.00,'Infants','2°C to 8°C','Available','2026-12-25'),
(27,5,'Cholera Vaccine (Oral)','Oral Cholera Vaccine (Dukoral)','Valneva',NULL,'Cholera',2,NULL,90,3200.00,'2 years and above','2°C to 8°C','Available','2026-08-15');

-- ---------------------------------------------------------------------
-- Triggers: keep `vaccines`.`name` and `vaccines`.`vaccine_name` in sync.
-- hospital_panel pages only ever set `vaccine_name`; VacciPortal pages
-- only ever read/set `name`. These triggers mean every panel can write
-- to either column and the other stays populated automatically.
-- ---------------------------------------------------------------------
DELIMITER $$
DROP TRIGGER IF EXISTS `trg_vaccines_before_insert`$$
CREATE TRIGGER `trg_vaccines_before_insert` BEFORE INSERT ON `vaccines`
FOR EACH ROW
BEGIN
  IF NEW.`name` IS NULL OR NEW.`name` = '' THEN
    SET NEW.`name` = NEW.`vaccine_name`;
  END IF;
  IF NEW.`vaccine_name` IS NULL OR NEW.`vaccine_name` = '' THEN
    SET NEW.`vaccine_name` = NEW.`name`;
  END IF;
END$$

DROP TRIGGER IF EXISTS `trg_vaccines_before_update`$$
CREATE TRIGGER `trg_vaccines_before_update` BEFORE UPDATE ON `vaccines`
FOR EACH ROW
BEGIN
  IF NEW.`name` IS NULL OR NEW.`name` = '' THEN
    SET NEW.`name` = NEW.`vaccine_name`;
  END IF;
  IF NEW.`vaccine_name` IS NULL OR NEW.`vaccine_name` = '' THEN
    SET NEW.`vaccine_name` = NEW.`name`;
  END IF;
END$$
DELIMITER ;

-- =====================================================================
-- TABLE: centres
-- From vacciportal.centres. "centers.php" pages in code now query this
-- table via a `centers` VIEW alias added below for compatibility.
-- =====================================================================
DROP TABLE IF EXISTS `centres`;
CREATE TABLE `centres` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `address` TEXT,
  `city` VARCHAR(60) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `type` VARCHAR(60) DEFAULT 'Government' COMMENT 'Government / Private / Mobile Unit etc',
  `capacity` INT DEFAULT 200,
  `status` ENUM('Active','Inactive') DEFAULT 'Active',
  `active` TINYINT(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `centres` (`id`,`name`,`address`,`city`,`phone`,`type`,`capacity`,`status`,`active`) VALUES
(1,'Civil Hospital Main','M.A. Jinnah Road, Karachi','Karachi','021-99215740','Government',500,'Active',1),
(2,'District Health Centre North','North Nazimabad, Karachi','Karachi','021-36805000','Government',300,'Active',1),
(3,'Community Health Unit South','Landhi, Karachi','Karachi','021-35090000','Government',250,'Active',1),
(4,'Lahore General Hospital','Shadman, Lahore','Lahore','042-99205000','Government',400,'Active',1),
(5,'PIMS Hospital','G-8/3, Islamabad','Islamabad','051-9261170','Government',350,'Active',1);

-- =====================================================================
-- TABLE: patients
-- From vacciportal.patients (richer schema). Replaces vaccination_db.patients.
-- =====================================================================
DROP TABLE IF EXISTS `patients`;
CREATE TABLE `patients` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `hospital_id` INT DEFAULT NULL COMMENT 'hospital where this patient is registered, if any',
  `first_name` VARCHAR(60) NOT NULL,
  `last_name` VARCHAR(60) NOT NULL,
  `cnic` VARCHAR(20) NOT NULL,
  `dob` DATE NOT NULL,
  `gender` ENUM('Male','Female','Other') DEFAULT 'Male',
  `phone` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `address` TEXT,
  `city` VARCHAR(60) DEFAULT NULL,
  `blood_group` VARCHAR(5) DEFAULT NULL,
  `conditions` TEXT,
  `registered_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cnic` (`cnic`),
  KEY `hospital_id` (`hospital_id`),
  CONSTRAINT `fk_patients_hospital` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `patients` (`id`,`hospital_id`,`first_name`,`last_name`,`cnic`,`dob`,`gender`,`phone`,`email`,`address`,`city`,`blood_group`,`conditions`) VALUES
(1,1,'Fatima','Zahra','42201-1234567-8','1992-03-15','Female','0300-1234567','fatima.zahra@email.com','House 5, Block A, Gulshan','Karachi','B+',NULL),
(2,5,'Ahmed','Raza','42201-9876543-2','1979-07-22','Male','0321-9876543','ahmed.raza@email.com','Flat 3, Defence Phase 6','Karachi','O+',NULL),
(3,2,'Sara','Malik','42301-1122334-5','1996-11-08','Female','0333-1122334','sara.malik@email.com','House 12, Johar Town','Lahore','A+',NULL),
(4,4,'Usman','Tariq','42101-5544332-1','1972-01-30','Male','0345-5544332','usman.tariq@email.com','Street 4, F-7/2','Islamabad','AB+',NULL),
(5,3,'Ayesha','Siddiqui','42201-7788990-3','2001-06-14','Female','0311-7788990','ayesha.s@email.com','Block C, North Nazimabad','Karachi','O-',NULL),
(6,2,'Bilal','Khan','42501-3344556-7','1986-09-03','Male','0302-3344556','bilal.khan@email.com','House 9, Gulberg III','Lahore','A-',NULL),
(7,1,'Nadia','Hussain','42201-6677889-0','1963-05-19','Female','0312-6677889','nadia.h@email.com','Flat 8, Clifton Block 2','Karachi','B-',NULL),
(8,4,'Tariq','Mahmood','42401-2233445-6','1977-12-25','Male','0321-2233445','tariq.m@email.com','House 22, Bahria Town','Lahore','B+',NULL),
(9,4,'Hina','Javed','42301-8899001-2','1993-04-07','Female','0300-8899001','hina.j@email.com','Street 7, G-11/2','Islamabad','AB-',NULL),
(10,2,'Kamran','Sheikh','42101-4455667-8','1969-08-11','Male','0333-4455667','kamran.s@email.com','House 3, DHA Phase 1','Lahore','O+',NULL),
(11,3,'Zainab','Qureshi','42201-3322110-9','1998-02-28','Female','0345-3322110','zainab.q@email.com','Block D, PECHS','Karachi','A+',NULL),
(12,4,'Rizwan','Akhtar','42501-7766554-3','1981-10-15','Male','0311-7766554','rizwan.a@email.com','House 6, Satellite Town','Islamabad','B+',NULL),
(13,1,'Hamza','Sheikh','42201-2345678-1','1990-04-12','Male','0300-1112233','hamza.sheikh@email.com','Flat 14, Garden East','Karachi','A+',NULL),
(14,1,'Mahnoor','Tariq','42201-3456789-2','1995-09-25','Female','0321-2223344','mahnoor.tariq@email.com','House 21, Gulistan-e-Johar','Karachi','B-',NULL),
(15,2,'Imran','Sajid','35202-4567891-3','1982-12-02','Male','0333-3334455','imran.sajid@email.com','House 8, Model Town','Lahore','O+',NULL),
(16,2,'Sidra','Farooq','35202-5678912-4','1988-06-30','Female','0345-4445566','sidra.farooq@email.com','Flat 6, Wapda Town','Lahore','AB+',NULL),
(17,3,'Junaid','Latif','42101-6789123-5','1975-02-18','Male','0311-5556677','junaid.latif@email.com','House 19, Korangi No. 3','Karachi','A-',NULL),
(18,3,'Rabia','Yousuf','42101-7891234-6','1999-08-09','Female','0322-6667788','rabia.yousuf@email.com','Street 11, Landhi','Karachi','B+',NULL),
(19,4,'Adnan','Bashir','35201-8912345-7','1968-11-21','Male','0334-7778899','adnan.bashir@email.com','House 30, Iqbal Town','Lahore','O-',NULL),
(20,4,'Mehwish','Ali','35201-9123456-8','1991-05-04','Female','0312-8889900','mehwish.ali@email.com','Flat 2, Township','Lahore','A+',NULL),
(21,5,'Sohail','Anwar','42301-1234987-9','1980-01-27','Male','0301-9991122','sohail.anwar@email.com','House 17, North Nazimabad','Karachi','AB-',NULL),
(22,5,'Saima','Rashid','42301-2345098-0','1997-07-14','Female','0345-1234567','saima.rashid@email.com','Flat 9, PECHS Block 6','Karachi','B+',NULL);

-- =====================================================================
-- TABLE: appointments
-- SINGLE unified appointment design. Replaces FOUR different/clashing
-- appointment schemas previously scattered across db dumps and pages
-- (vacciportal.appointments, vaccination_db.appointments,
-- VacciPortal/book-appointment.php's centers/vaccine_id version,
-- VacciPortal/vaccination.php's first_name/last_name version).
-- =====================================================================
DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `patient_id` INT DEFAULT NULL COMMENT 'linked patient if registered, else guest booking via full_name/cnic below',
  `full_name` VARCHAR(150) DEFAULT NULL COMMENT 'used for guest bookings without a patient_id',
  `cnic` VARCHAR(20) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `city` VARCHAR(60) DEFAULT NULL,
  `vaccine_id` INT NOT NULL,
  `centre_id` INT DEFAULT NULL,
  `dose_number` TINYINT DEFAULT 1,
  `appt_date` DATE NOT NULL,
  `appt_time` TIME DEFAULT NULL,
  `status` ENUM('Pending','Scheduled','Completed','Cancelled','No-Show') DEFAULT 'Pending',
  `notes` TEXT,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `vaccine_id` (`vaccine_id`),
  KEY `centre_id` (`centre_id`),
  CONSTRAINT `fk_appt_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_appt_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_appt_centre` FOREIGN KEY (`centre_id`) REFERENCES `centres` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `appointments` (`id`,`patient_id`,`full_name`,`cnic`,`phone`,`email`,`city`,`vaccine_id`,`centre_id`,`dose_number`,`appt_date`,`appt_time`,`status`,`notes`) VALUES
(1,3,'Sara Malik','42301-1122334-5','0333-1122334','sara.malik@email.com','Lahore',7,4,2,'2026-07-06','10:00:00','Scheduled',NULL),
(2,6,'Bilal Khan','42501-3344556-7','0302-3344556','bilal.khan@email.com','Lahore',1,2,1,'2026-06-20','09:30:00','Scheduled',NULL),
(3,8,'Tariq Mahmood','42401-2233445-6','0321-2233445','tariq.m@email.com','Lahore',7,4,2,'2026-07-01','11:00:00','Scheduled',NULL),
(4,10,'Kamran Sheikh','42101-4455667-8','0333-4455667','kamran.s@email.com','Lahore',1,1,1,'2026-06-25','14:00:00','Scheduled',NULL),
(5,11,'Zainab Qureshi','42201-3322110-9','0345-3322110','zainab.q@email.com','Karachi',2,1,2,'2026-07-14','10:30:00','Scheduled',NULL),
(6,13,'Hamza Sheikh','42201-2345678-1','0300-1112233','hamza.sheikh@email.com','Karachi',23,1,1,'2026-07-20','09:00:00','Scheduled',NULL),
(7,15,'Imran Sajid','35202-4567891-3','0333-3334455','imran.sajid@email.com','Lahore',24,4,1,'2026-07-18','11:30:00','Pending',NULL),
(8,17,'Junaid Latif','42101-6789123-5','0311-5556677','junaid.latif@email.com','Karachi',25,3,1,'2026-07-22','10:00:00','Scheduled',NULL),
(9,19,'Adnan Bashir','35201-8912345-7','0334-7778899','adnan.bashir@email.com','Lahore',26,4,1,'2026-07-25','13:00:00','Pending',NULL),
(10,21,'Sohail Anwar','42301-1234987-9','0301-9991122','sohail.anwar@email.com','Karachi',27,2,1,'2026-07-28','15:30:00','Scheduled',NULL);

-- =====================================================================
-- TABLE: vaccinations
-- Dose records actually administered. From vacciportal.vaccinations.
-- =====================================================================
DROP TABLE IF EXISTS `vaccinations`;
CREATE TABLE `vaccinations` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `patient_id` INT NOT NULL,
  `vaccine_id` INT NOT NULL,
  `dose_number` TINYINT DEFAULT 1,
  `date_given` DATE NOT NULL,
  `batch_number` VARCHAR(50) DEFAULT NULL,
  `centre_id` INT DEFAULT NULL,
  `administered_by` VARCHAR(100) DEFAULT NULL,
  `side_effects` TEXT,
  `next_dose_date` DATE DEFAULT NULL,
  `certificate_no` VARCHAR(80) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificate_no` (`certificate_no`),
  KEY `patient_id` (`patient_id`),
  KEY `vaccine_id` (`vaccine_id`),
  KEY `centre_id` (`centre_id`),
  CONSTRAINT `fk_vacc_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vacc_vaccine` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vacc_centre` FOREIGN KEY (`centre_id`) REFERENCES `centres` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vaccinations` (`id`,`patient_id`,`vaccine_id`,`dose_number`,`date_given`,`batch_number`,`centre_id`,`administered_by`,`next_dose_date`,`certificate_no`) VALUES
(1,1,1,1,'2026-03-10','PFZ-2026-001',1,'Dr. Aisha Khan','2026-04-14','CERT-2026-001A'),
(2,1,1,2,'2026-05-10','PFZ-2026-045',1,'Dr. Aisha Khan',NULL,'CERT-2026-001B'),
(3,2,2,1,'2026-01-15','MOD-2026-011',2,'Dr. Imran Ali','2026-02-26','CERT-2026-002A'),
(4,2,2,2,'2026-05-05','MOD-2026-089',2,'Dr. Imran Ali',NULL,'CERT-2026-002B'),
(5,3,7,1,'2026-06-01','AZ-2026-034',4,'Dr. Sara Waqas','2026-07-06','CERT-2026-003A'),
(6,4,6,1,'2025-12-10','SPH-2025-022',5,'Dr. Zafar Iqbal','2026-01-10','CERT-2026-004A'),
(7,4,6,2,'2026-04-15','SPH-2026-055',5,'Dr. Zafar Iqbal',NULL,'CERT-2026-004B'),
(8,5,18,1,'2026-05-20','JJ-2026-019',1,'Dr. Aisha Khan',NULL,'CERT-2026-005A'),
(9,7,2,1,'2025-11-08','MOD-2025-077',3,'Nurse Rabia','2025-12-20','CERT-2026-007A'),
(10,7,2,2,'2026-03-08','MOD-2026-031',3,'Nurse Rabia',NULL,'CERT-2026-007B'),
(11,9,6,1,'2026-04-12','SPH-2026-041',5,'Dr. Zafar Iqbal','2026-05-12','CERT-2026-009A'),
(12,9,6,2,'2026-06-12','SPH-2026-099',5,'Dr. Zafar Iqbal',NULL,'CERT-2026-009B'),
(13,11,2,1,'2026-06-02','MOD-2026-101',1,'Dr. Aisha Khan','2026-07-14','CERT-2026-011A'),
(14,12,7,1,'2026-03-05','AZ-2026-012',5,'Dr. Zafar Iqbal','2026-04-09','CERT-2026-012A'),
(15,12,7,2,'2026-05-01','AZ-2026-061',5,'Dr. Zafar Iqbal',NULL,'CERT-2026-012B'),
(16,14,1,1,'2026-06-10','PFZ-2026-077',1,'Dr. Imran Ali','2026-07-15','CERT-2026-014A'),
(17,16,8,1,'2026-05-25','TYP-2026-009',4,'Dr. Sara Waqas',NULL,'CERT-2026-016A'),
(18,18,11,1,'2026-06-05','POL-2026-201',3,'Dr. Zafar Iqbal','2026-08-05','CERT-2026-018A'),
(19,20,15,1,'2026-06-15','DPT-2026-310',5,'Dr. Nida Farooq','2026-07-15','CERT-2026-019A'),
(20,22,19,1,'2026-06-20','JJ-2026-088',1,'Dr. Waqas Mehmood',NULL,'CERT-2026-022A');

-- =====================================================================
-- TABLE: certificates
-- Backs covid_admin/certificates.php — issued vaccination certificates.
-- =====================================================================
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `vaccination_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `certificate_no` VARCHAR(80) NOT NULL,
  `issued_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `issued_by` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('Issued','Revoked') DEFAULT 'Issued',
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificate_no` (`certificate_no`),
  KEY `vaccination_id` (`vaccination_id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `fk_cert_vaccination` FOREIGN KEY (`vaccination_id`) REFERENCES `vaccinations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cert_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `certificates` (`vaccination_id`,`patient_id`,`certificate_no`,`issued_by`,`status`) VALUES
(2,1,'CERT-2026-001B','Dr. Aisha Khan','Issued'),
(4,2,'CERT-2026-002B','Dr. Imran Ali','Issued'),
(7,4,'CERT-2026-004B','Dr. Zafar Iqbal','Issued'),
(10,7,'CERT-2026-007B','Nurse Rabia','Issued'),
(12,9,'CERT-2026-009B','Dr. Zafar Iqbal','Issued'),
(15,12,'CERT-2026-012B','Dr. Zafar Iqbal','Issued'),
(17,16,'CERT-2026-016A','Dr. Sara Waqas','Issued'),
(20,22,'CERT-2026-022A','Dr. Waqas Mehmood','Issued');

-- =====================================================================
-- TABLE: contact_messages
-- From vaccination_db.contact_messages — used by VacciPortal/contact.php
-- =====================================================================
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `query_type` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('New','Read','Resolved') DEFAULT 'New',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `contact_messages` (`full_name`,`phone`,`email`,`query_type`,`subject`,`message`,`status`) VALUES
('Shahnoor Habib','03191989216','shahnoorhabib464@gmail.com','Appointment Booking','Soon as possible','I have a flight, need an early slot.','New');

-- =====================================================================
-- TABLE: alerts
-- Backs covid_admin/alerts.php — system / staff notifications.
-- =====================================================================
DROP TABLE IF EXISTS `alerts`;
CREATE TABLE `alerts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `severity` ENUM('Info','Warning','Critical') DEFAULT 'Info',
  `related_hospital_id` INT DEFAULT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `related_hospital_id` (`related_hospital_id`),
  CONSTRAINT `fk_alerts_hospital` FOREIGN KEY (`related_hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `alerts` (`title`,`message`,`severity`,`related_hospital_id`,`is_read`) VALUES
('Low Stock: AstraZeneca','AstraZeneca (Vaxzevria) is Out of Stock at Shaukat Khanum Memorial Cancer Hospital.','Critical',2,0),
('Vaccine Expiring Soon','Influenza Vaccine batch expires on 2026-05-10. Plan redistribution.','Warning',1,0),
('New Hospital Registered','Liaquat National Hospital was added to the network.','Info',5,1);

-- =====================================================================
-- COMPATIBILITY VIEW: centers
-- Some pages (VacciPortal/book-appointment.php, centers.php) reference
-- a table named "centers" (US spelling). Map it onto `centres` so no
-- code needs special-casing the spelling.
-- =====================================================================
DROP VIEW IF EXISTS `centers`;
CREATE VIEW `centers` AS SELECT * FROM `centres`;

-- =====================================================================
-- VIEW: vw_patient_vaccination_status
-- From vacciportal.sql — per-patient dose completion summary.
-- =====================================================================
DROP VIEW IF EXISTS `vw_patient_vaccination_status`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vw_patient_vaccination_status` AS
SELECT
  `p`.`id` AS `id`,
  CONCAT(`p`.`first_name`,' ',`p`.`last_name`) AS `patient_name`,
  `p`.`cnic` AS `cnic`,
  `p`.`phone` AS `phone`,
  `p`.`city` AS `city`,
  `v`.`name` AS `vaccine`,
  `v`.`doses_required` AS `doses_required`,
  COUNT(`vac`.`id`) AS `doses_received`,
  MAX(`vac`.`date_given`) AS `last_dose_date`,
  (CASE
     WHEN COUNT(`vac`.`id`) = 0 THEN 'Not Vaccinated'
     WHEN COUNT(`vac`.`id`) >= `v`.`doses_required` THEN 'Fully Vaccinated'
     ELSE 'Partially Vaccinated'
   END) AS `status`
FROM ((`patients` `p`
  LEFT JOIN `vaccinations` `vac` ON (`vac`.`patient_id` = `p`.`id`))
  LEFT JOIN `vaccines` `v` ON (`v`.`id` = `vac`.`vaccine_id`))
GROUP BY `p`.`id`, `v`.`id`;

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- ==========================================================
-- Database: isotechph_cms
-- ==========================================================

-- --------------------------------------------------------
-- ADMIN ACCOUNT
-- --------------------------------------------------------

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
    `id`       INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created`  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `admins` WRITE;
INSERT INTO `admins` (`id`, `username`, `password`, `created`) VALUES 
(1, 'admin', '$2y$12$saSKiVoYHbnpNpEBfC55NebvDlu7qBli57WHaDVM9MKTLOJQnBlb6', '2026-05-10 08:15:50');
UNLOCK TABLES;


-- --------------------------------------------------------
-- HERO SECTIONS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `site_content`;
CREATE TABLE `site_content` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `content_key`   VARCHAR(100) NOT NULL,
    `content_value` TEXT NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `content_key` (`content_key`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `site_content` WRITE;
INSERT INTO `site_content` (`id`, `content_key`, `content_value`) VALUES 
(1, 'hero_headline', 'We Don\'t Just Consult. We Deliver Compliance. Edited'),
(2, 'hero_subheadline', 'The only firm with a visually verified 100% first-pass rate for ISO 9001, Environment, and Safety audits. Edited'),
(3, 'hero_image', 'assets/img/hero.webp'),
(4, 'stat_years', '21'),
(5, 'stat_audits', '501'),
(6, 'stat_success', '99'),
(7, 'about_hero_headline', 'Guardians of Quality.'),
(8, 'about_hero_subheadline', 'Meet the consultants who have maintained a perfect audit record for over two decades.'),
(9, 'about_history_headline', 'Our History of Compliance'),
(10, 'about_history_subheadline', 'Two decades of setting the standard for audit preparation.'),
(11, 'about_hero_image', 'assets/img/about_hero.webp'),
(12, 'contact_hero_headline', 'Start Your Certification Journey'),
(13, 'contact_hero_subheadline', 'Ready to upgrade your business standards? Send us a message.'),
(14, 'contact_hero_image', 'assets/img/contact_hero.webp'),
(15, 'contact_address', 'Unit 402, Business Tower, Makati City'),
(16, 'contact_phone', '+63 917 123 4567'),
(17, 'contact_email', 'consult@iso-services.ph'),
(18, 'portfolio_hero_headline', 'Proven Results.'),
(19, 'portfolio_hero_subheadline', 'From local SMEs to multinational corporations, we deliver certification success.'),
(36, 'portfolio_hero_image', 'assets/img/partner_hero.webp'),
(37, 'services_hero_headline', 'ISO Consulting Services'),
(38, 'services_hero_subheadline', 'Practical support for ISO 9001, ISO 14001, ISO 45001, and Data Privacy compliance, built around clear evidence and audit-ready systems.'),
(39, 'services_hero_image', 'assets/img/corporate.webp'),
(40, 'blog_hero_headline', 'ISO Insights & Updates'),
(41, 'blog_hero_subheadline', 'Short, practical articles on certification readiness, internal audits, corrective actions, and compliance trends for Philippine organizations.'),
(42, 'blog_hero_image', 'assets/img/classroom.webp');
UNLOCK TABLES;


-- --------------------------------------------------------
-- HOME: AUDIT CHECKLIST
-- --------------------------------------------------------

DROP TABLE IF EXISTS `audit_checklist`;
CREATE TABLE `audit_checklist` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `category`      ENUM('leadership','operations','performance') NOT NULL,
    `item_text`     TEXT NOT NULL,
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `audit_checklist` WRITE;
INSERT INTO `audit_checklist` (`id`, `category`, `item_text`, `display_order`) VALUES 
(1, 'leadership', 'We have a documented Quality/Safety/Privacy Policy.', 1),
(2, 'leadership', 'Top management has assigned specific roles and responsibilities.', 2),
(3, 'operations', 'Standard Operating Procedures (SOPs) are documented and updated.', 1),
(4, 'operations', 'We have a system for managing and controlling documented information.', 2),
(5, 'operations', 'Risks and opportunities have been identified and addressed.', 3),
(6, 'performance', 'We conduct regular internal audits.', 1),
(7, 'performance', 'We have a process for handling non-conformities and corrective actions.', 2);
UNLOCK TABLES;


-- --------------------------------------------------------
-- HOME: GALLERY
-- --------------------------------------------------------

DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `image_path`    VARCHAR(255) NOT NULL,
    `title`         VARCHAR(255) DEFAULT '',
    `subtitle`      VARCHAR(255) DEFAULT '',
    `category`      ENUM('audit','training') DEFAULT 'audit',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `gallery` WRITE;
INSERT INTO `gallery` (`id`, `image_path`, `title`, `subtitle`, `category`, `display_order`) VALUES 
(1, 'assets/img/corporate.webp', 'Safety Audit', 'Manufacturing Plant, Laguna', 'audit', 1),
(2, 'assets/img/safety.webp', 'ISO 9001 Workshop', 'Executive Boardroom', 'training', 2),
(3, 'assets/img/inspection.webp', 'Environmental Check', 'Chemical Facility', 'audit', 3),
(4, 'assets/img/classroom.webp', 'Internal Auditor Course', 'Makati Office', 'training', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- HOME: FAQS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE `faqs` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `question`      TEXT NOT NULL,
    `answer`        TEXT NOT NULL,
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `faqs` WRITE;
INSERT INTO `faqs` (`id`, `question`, `answer`, `display_order`) VALUES 
(1, 'How long does the certification process take?', 'Typically, the entire process takes between 3 to 6 months. This depends heavily on the size of your organization and how much existing documentation you currently have in place. We will give you a precise timeline after our initial Gap Analysis.', 1),
(2, 'Do you guarantee that we will pass the audit?', 'Yes. We have maintained a 100% first-pass rate for over two decades. Because we conduct a rigorous "dress rehearsal" internal audit before the official third-party audit, we never let our clients face the auditors unless we are absolutely certain they are ready.', 2),
(3, 'Do we have to stop daily operations during the audit?', 'Not at all. The audit is largely observational. While auditors will need to interview specific key personnel and review documents, your daily business operations, manufacturing floors, and customer services will continue as normal.', 3),
(4, 'What happens if an auditor finds a "non-conformity"?', 'A minor non-conformity is simply a gap that needs to be fixed. It does not mean you failed! If one is found, we will guide your team on writing the required Corrective Action Plan (CAP) to satisfy the auditor and secure your certification.', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- ABOUT: TIMELINE
-- --------------------------------------------------------

DROP TABLE IF EXISTS `about_timeline`;
CREATE TABLE `about_timeline` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `year`          VARCHAR(10) NOT NULL,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT,
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `about_timeline` WRITE;
INSERT INTO `about_timeline` (`id`, `year`, `title`, `description`, `display_order`) VALUES 
(1, '2005', 'The Beginning', 'Founded by a group of lead auditors with a mission to simplify ISO compliance for Philippine SMEs.', 1),
(2, '2010', 'First 100 Audits', 'Achieved a milestone of 100 successful certifications across Manufacturing and Construction sectors.', 2),
(3, '2018', 'Safety & Environment', 'Expanded services to include ISO 45001 (Safety) and ISO 14001 (Environment), maintaining a 100% pass rate.', 3),
(4, '2024', 'Data Privacy Leader', 'Officially recognized for RA 10173 (Data Privacy) compliance consulting, securing data for top tech firms.', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- ABOUT: TEAM MEMBERS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(255) NOT NULL,
    `role`          VARCHAR(255) NOT NULL,
    `description`   TEXT,
    `image_path`    VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `team_members` WRITE;
INSERT INTO `team_members` (`id`, `name`, `role`, `description`, `image_path`, `display_order`) VALUES 
(1, 'Erika A.', 'Lead Quality Auditor', 'ISO 9001 Master • 15 Yrs Exp', 'assets/img/erika.webp', 1),
(2, 'Rommel E.', 'Safety Specialist', 'ISO 45001 • OSH Practitioner', 'assets/img/rommel.webp', 2),
(3, 'Allaine R.', 'Data Privacy Officer', 'DPO Level 2 • InfoSec Expert', 'assets/img/allaine.webp', 3),
(4, 'Katelyn W.', 'Senior Trainer', 'Certified Coach • ISO 14001', 'assets/img/katelyn.webp', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- ABOUT: COMMITMENTS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `about_commitments`;
CREATE TABLE `about_commitments` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT NOT NULL,
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `about_commitments` WRITE;
INSERT INTO `about_commitments` (`id`, `title`, `description`, `display_order`) VALUES 
(1, 'Quality Policy (ISO 9001)', 'We are committed to providing error-free consulting services that strictly adhere to international standards. We measure our success by our client\'s audit pass rate (100%) and continuous improvement of our internal training modules.', 1),
(2, 'Data Privacy Statement (RA 10173)', 'All client data, including proprietary processes and employee records, is handled with strict confidentiality. We are registered with the National Privacy Commission and utilize encrypted cloud storage for all documentation.', 2),
(3, 'Health & Safety Commitment', 'Our consultants follow strict OSH protocols when visiting client sites. We conduct risk assessments prior to every engagement to ensure the safety of our team and yours.', 3);
UNLOCK TABLES;


-- --------------------------------------------------------
-- ABOUT: LOGOS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `about_logos`;
CREATE TABLE `about_logos` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `image_path`    VARCHAR(255) NOT NULL,
    `alt_text`      VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `about_logos` WRITE;
INSERT INTO `about_logos` (`id`, `image_path`, `alt_text`, `display_order`) VALUES 
(1, 'assets/img/npc_logo.webp', 'National Privacy Commission', 1),
(2, 'assets/img/iso_logo.webp', 'ISO 9001 Certified', 2),
(3, 'assets/img/dti_logo.webp', 'DTI Registered', 3),
(4, 'assets/img/bir_logo.webp', 'Safety Organization', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- SERVICES: SERVICE CARDS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `service_cards`;
CREATE TABLE `service_cards` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `icon_class`    VARCHAR(100) DEFAULT 'fa-award',
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT NOT NULL,
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `service_cards` WRITE;
INSERT INTO `service_cards` (`id`, `icon_class`, `title`, `description`, `display_order`) VALUES
(1, 'fa-award', 'ISO 9001 Quality Management', 'Build a practical quality management system with controlled documentation, measurable objectives, internal audits, and corrective action workflows.', 1),
(2, 'fa-leaf', 'ISO 14001 Environmental Management', 'Identify environmental aspects, compliance obligations, operational controls, and improvement programs that auditors can verify.', 2),
(3, 'fa-helmet-safety', 'ISO 45001 Occupational Health & Safety', 'Strengthen hazard identification, risk controls, incident reporting, emergency preparedness, and worker participation.', 3),
(4, 'fa-shield-halved', 'Data Privacy Compliance', 'Prepare privacy notices, data maps, breach response processes, and accountability evidence aligned with RA 10173.', 4);
UNLOCK TABLES;


-- --------------------------------------------------------
-- PORTFOLIO: PROJECTS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `portfolio_projects`;
CREATE TABLE `portfolio_projects` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `company`       VARCHAR(255) NOT NULL,
    `tag`           VARCHAR(100) DEFAULT '',
    `summary`       TEXT,
    `results`       TEXT,
    `image_path`    VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `portfolio_projects` WRITE;
INSERT INTO `portfolio_projects` (`id`, `company`, `tag`, `summary`, `results`, `image_path`, `display_order`) VALUES 
(1, 'MegaBuild Construction Corp.', 'ISO 45001', 'Achieved Occupational Health & Safety certification with Zero Non-Conformities.', '✓ Reduced site accidents by 40%\n✓ Certified in 6 Months', 'assets/img/project_construction.webp', 1),
(2, 'Phil-Foods Manufacturing', 'ISO 9001', 'Streamlined quality management systems for a top food exporter.', '✓ 20% Increase in Efficiency\n✓ Passed Audit First Try', 'assets/img/project_factory.webp', 2),
(3, 'TechSolutions Inc.', 'Data Privacy', 'Full compliance with NPC (Data Privacy Act) for a BPO company handling sensitive data.', '✓ Secured Client Trust\n✓ Staff Training Completed', 'assets/img/project_it.webp', 3);
UNLOCK TABLES;


-- --------------------------------------------------------
-- PORTFOLIO: TESTIMONIALS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `quote`         TEXT NOT NULL,
    `author_name`   VARCHAR(255) NOT NULL,
    `author_role`   VARCHAR(255) DEFAULT '',
    `video_url`     VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `testimonials` WRITE;
INSERT INTO `testimonials` (`id`, `quote`, `author_name`, `author_role`, `video_url`, `display_order`) VALUES 
(1, 'Their consultants made the ISO terms easy to understand. We got certified faster than expected.', 'Engr. Santos', 'Project Manager, MegaBuild', '', 1),
(2, 'Professional, strict but fair. They prepared us so well that the actual audit felt easy.', 'Ms. Reyes', 'HR Director, TechSolutions', '', 2),
(3, 'The visual verification method was a game changer. It removed the guesswork.', 'Mr. Dela Cruz', 'Operations Manager, Phil-Foods', '', 3);
UNLOCK TABLES;


-- --------------------------------------------------------
-- PORTFOLIO: CLIENT LOGOS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `portfolio_client_logos`;
CREATE TABLE `portfolio_client_logos` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `image_path`    VARCHAR(255) NOT NULL,
    `alt_text`      VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `portfolio_client_logos` WRITE;
INSERT INTO `portfolio_client_logos` (`id`, `image_path`, `alt_text`, `display_order`) VALUES 
(1, 'assets/img/eei_logo.webp', 'EEI Corporation', 1),
(2, 'assets/img/bdo_logo.webp', 'BDO Unibank', 2),
(3, 'assets/img/dpwh_logo.webp', 'DPWH', 3),
(4, 'assets/img/meralco_logo.webp', 'Meralco', 4),
(5, 'assets/img/camella_logo.webp', 'Camella Homes', 5);
UNLOCK TABLES;


-- --------------------------------------------------------
-- BLOG: ISO UPDATES
-- --------------------------------------------------------

DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
    `id`            INT NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(255) NOT NULL,
    `slug`          VARCHAR(255) NOT NULL,
    `excerpt`       TEXT,
    `body`          TEXT NOT NULL,
    `is_published` TINYINT(1) DEFAULT '1',
    `display_order` INT DEFAULT '0',
    `published_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `blog_posts` WRITE;
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `excerpt`, `body`, `is_published`, `display_order`, `published_at`) VALUES
(1, 'How to Prepare for an ISO 9001 Internal Audit', 'prepare-for-iso-9001-internal-audit', 'A practical checklist for organizing evidence before your internal audit.', 'Start with your process map, quality policy, objectives, document control list, risk register, and corrective action log. Assign process owners before the audit date and make sure each owner can explain the evidence behind their process controls.', 1, 1, '2026-05-11 09:00:00'),
(2, 'Why Corrective Actions Matter After Certification', 'why-corrective-actions-matter', 'Certification is only the starting point. Corrective actions keep the system alive.', 'A strong corrective action process helps your organization identify root causes, assign owners, verify effectiveness, and prevent repeat findings. Auditors look for evidence that improvements are completed and reviewed, not just documented.', 1, 2, '2026-05-12 09:00:00'),
(3, 'What Auditors Look for in Document Control', 'what-auditors-look-for-in-document-control', 'Document control is more than file storage. It proves your team is using the right information at the right time.', 'Auditors usually check whether documents are approved, current, accessible to the right people, protected from unintended changes, and removed from use when obsolete. Keep a master list, assign owners, and make sure employees can explain where they find controlled procedures.', 1, 3, '2026-05-13 09:00:00'),
(4, 'ISO 45001 Basics for Construction Teams', 'iso-45001-basics-for-construction-teams', 'A short guide to the safety evidence construction teams should prepare before certification.', 'Construction teams should prepare hazard identification records, risk assessments, toolbox meeting logs, incident reports, emergency drills, PPE controls, and contractor coordination records. The strongest systems show worker participation and follow-through on corrective actions.', 1, 4, '2026-05-14 09:00:00'),
(5, 'Preparing for Data Privacy Compliance Reviews', 'preparing-for-data-privacy-compliance-reviews', 'Data privacy compliance starts with knowing what personal data you collect, why you collect it, and who can access it.', 'Begin with a data inventory, privacy notices, consent records where applicable, access control policies, breach response procedures, and retention rules. Review whether employees understand how to handle personal data and when to escalate potential incidents.', 1, 5, '2026-05-15 09:00:00'),
(6, 'Common Causes of Audit Findings', 'common-causes-of-audit-findings', 'Most audit findings come from gaps between written procedures and actual practice.', 'Common findings include outdated procedures, missing records, unclear responsibilities, incomplete corrective actions, and employees who are unaware of documented processes. A good internal audit should test both the paperwork and the way work is actually performed.', 1, 6, '2026-05-16 09:00:00');
UNLOCK TABLES;


-- --------------------------------------------------------
-- CONTACT: SUBMISSIONS
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_submissions`;
CREATE TABLE `contact_submissions` (
    `id`        INT NOT NULL AUTO_INCREMENT,
    `name`      VARCHAR(255) NOT NULL,
    `email`     VARCHAR(255) NOT NULL,
    `subject`   VARCHAR(255) DEFAULT '',
    `message`   TEXT NOT NULL,
    `is_read`   TINYINT(1) DEFAULT '0',
    `submitted` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `contact_submissions` WRITE;
INSERT INTO `contact_submissions` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `submitted`) VALUES 
(1, 'Juan Dela Cruz', 'email@gmail.com', 'ISO 9001 (Quality)', 'sample message', 1, '2026-05-10 13:57:29');
UNLOCK TABLES;


-- --------------------------------------------------------
-- CONTACT: SATISFACTION SURVEY
-- --------------------------------------------------------

DROP TABLE IF EXISTS `satisfaction_survey`;
CREATE TABLE `satisfaction_survey` (
    `id`           INT NOT NULL AUTO_INCREMENT,
    `client_name`  VARCHAR(255) NOT NULL,
    `service_type` VARCHAR(100) DEFAULT '',
    `rating`       INT NOT NULL,
    `feedback`     TEXT,
    `submitted_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

LOCK TABLES `satisfaction_survey` WRITE;
INSERT INTO `satisfaction_survey` (`id`, `client_name`, `service_type`, `rating`, `feedback`, `submitted_at`) VALUES 
(1, 'Test Client Rommel', 'ISO 9001 (Quality Management)', 5, 'Excellent service and highly professional team.', '2026-05-11 10:00:00');
UNLOCK TABLES;

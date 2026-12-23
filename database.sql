
CREATE DATABASE IF NOT EXISTS `olahin` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `olahin`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `interests`;
DROP TABLE IF EXISTS `waste_items`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `seq`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id`            VARCHAR(20)  NOT NULL,
  `role`          ENUM('brand','seeker') NOT NULL,
  `name`          VARCHAR(80)  NOT NULL,
  `email`         VARCHAR(190) NOT NULL,
  `phone`         VARCHAR(40)  NOT NULL DEFAULT '',
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_seq` (`seq`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `waste_items` (
  `seq`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id`             VARCHAR(20)  NOT NULL,
  `owner_id`       VARCHAR(20)  NULL,
  `brand`          VARCHAR(100) NOT NULL,
  `material`       VARCHAR(30)  NOT NULL,
  `condition`      VARCHAR(20)  NOT NULL,
  `quantity`       INT UNSIGNED NOT NULL,
  `unit`           VARCHAR(10)  NOT NULL DEFAULT 'kg',
  `color`          VARCHAR(255) NOT NULL DEFAULT '',
  `location`       VARCHAR(255) NOT NULL,
  `recommendation` VARCHAR(20)  NOT NULL,
  `description`    TEXT         NOT NULL,
  `status`         VARCHAR(20)  NOT NULL DEFAULT 'Pending',
  `image`          VARCHAR(255) NOT NULL DEFAULT '',
  `created_at`     DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_items_seq` (`seq`),
  KEY `idx_items_owner` (`owner_id`),
  KEY `idx_items_status` (`status`),
  CONSTRAINT `fk_items_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `interests` (
  `seq`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id`         VARCHAR(20)  NOT NULL,
  `listing_id` VARCHAR(20)  NOT NULL,
  `seeker_id`  VARCHAR(20)  NOT NULL,
  `message`    VARCHAR(300) NOT NULL DEFAULT '',
  `status`     VARCHAR(20)  NOT NULL DEFAULT 'Sent',
  `created_at` DATETIME     NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_interests_seq` (`seq`),
  UNIQUE KEY `uq_interest_once` (`listing_id`, `seeker_id`),
  KEY `idx_interests_seeker` (`seeker_id`),
  CONSTRAINT `fk_interests_listing` FOREIGN KEY (`listing_id`) REFERENCES `waste_items` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_interests_seeker` FOREIGN KEY (`seeker_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `users` (`id`,`role`,`name`,`email`,`phone`,`password_hash`,`created_at`) VALUES
('U-1001','brand','Atelier Nusa','brand@olahin.id','0812-0000-1001','$2y$12$Atqpy89KnVgaGmRWjMOfl.UT7xduZ2SqCLO4c9owwu2SAXJAldq7y','2026-12-01 09:00:00'),
('U-1002','seeker','Rina Maker Studio','seeker@olahin.id','0812-0000-1002','$2y$12$HDlZrmvQ7xIGhjy5.cS/suXsh6yf71Rfq0e7sx4Mg4fZNQODaee4G','2026-12-01 09:30:00');

INSERT INTO `waste_items` (`id`,`owner_id`,`brand`,`material`,`condition`,`quantity`,`unit`,`color`,`location`,`recommendation`,`description`,`status`,`image`,`created_at`) VALUES
('LL-1001','U-1001','Atelier Nusa','Cotton','Good',35,'kg','Natural / cream','Jakarta Selatan','Reuse','Sisa kain katun dari produksi kemeja. Sudah dipilah dan disimpan kering.','Available','','2026-11-28 10:00:00'),
('LL-1002',NULL,'Sora Garment','Denim','Fair',22,'kg','Indigo','Tangerang','Upcycle','Potongan denim kecil dan panel sisa produksi jeans.','Available','','2026-11-27 10:00:00'),
('LL-1003',NULL,'Kain Kita Studio','Polyester','Worn',48,'kg','Mixed','Bandung','Recycle','Sisa polyester dari proses cutting, kondisi masih kering.','Available','','2026-11-26 10:00:00'),
('LL-4358',NULL,'Mengkuku Polonet','Denim','Good',500,'kg','Navy','Jakarta Selatan','Reuse','Dari pabrik denim','Pending','uploads/textile_b0a4eb8b0fc1e47d.webp','2026-12-16 03:27:20');

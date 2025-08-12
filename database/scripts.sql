

CREATE TABLE `link` (
     `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `original_url` TEXT NOT NULL,
     `short_code` VARCHAR(10) NOT NULL UNIQUE,
     `qr_image` VARCHAR(255) DEFAULT NULL,
     `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `visit_count` INT NOT NULL DEFAULT 0,
     `last_visited_at` DATETIME DEFAULT NULL,
     `last_visited_ip` VARCHAR(45) DEFAULT NULL,
     `is_active` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

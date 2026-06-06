-- KasperMod: simple social posts (24h) + reactions + comments

CREATE TABLE IF NOT EXISTS `kasper_posts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `content` TEXT NULL,
  `image_path` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL,
  `expires_at` DATETIME NOT NULL,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kasper_posts_expires_at` (`expires_at`),
  KEY `idx_kasper_posts_deleted_at` (`deleted_at`),
  KEY `idx_kasper_posts_user_id` (`user_id`),
  CONSTRAINT `fk_kasper_posts_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kasper_post_reactions` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `post_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `reaction` ENUM('like','dislike') NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kasper_post_reaction` (`post_id`, `user_id`),
  KEY `idx_kasper_post_reactions_post` (`post_id`),
  KEY `idx_kasper_post_reactions_user` (`user_id`),
  CONSTRAINT `fk_kasper_react_post` FOREIGN KEY (`post_id`) REFERENCES `kasper_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_kasper_react_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kasper_post_comments` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `post_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `comment` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kasper_comments_post` (`post_id`),
  KEY `idx_kasper_comments_user` (`user_id`),
  KEY `idx_kasper_comments_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_kasper_comment_post` FOREIGN KEY (`post_id`) REFERENCES `kasper_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_kasper_comment_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Backfill expires_at for existing posts if table existed without expires_at.
-- (Safe no-op when expires_at already set by inserts)
UPDATE `kasper_posts`
SET `expires_at` = DATE_ADD(`created_at`, INTERVAL 24 HOUR)
WHERE `expires_at` IS NULL;

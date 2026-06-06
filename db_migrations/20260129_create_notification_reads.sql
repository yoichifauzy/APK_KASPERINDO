-- Notification read tracking for KasperMod + Announcements

CREATE TABLE IF NOT EXISTS `kaspermod_notification_reads` (
  `user_id` INT NOT NULL,
  `last_seen_at` DATETIME NOT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_kaspermod_notif_reads_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `announcement_reads` (
  `user_id` INT NOT NULL,
  `last_seen_at` DATETIME NOT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `fk_announcement_reads_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Forum chat read tracking (per topic)
CREATE TABLE IF NOT EXISTS `forum_topic_reads` (
  `user_id` INT NOT NULL,
  `topic_id` INT NOT NULL,
  `last_seen_at` DATETIME NOT NULL,
  PRIMARY KEY (`user_id`, `topic_id`),
  KEY `idx_forum_topic_reads_topic` (`topic_id`),
  CONSTRAINT `fk_forum_topic_reads_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `fk_forum_topic_reads_topic` FOREIGN KEY (`topic_id`) REFERENCES `discussion_topics` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

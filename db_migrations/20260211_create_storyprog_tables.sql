-- StoryProg: ephemeral stories like Instagram/WhatsApp
-- Expires automatically after 24 hours (enforced by app cleanup + optional cron)

CREATE TABLE IF NOT EXISTS storyprog_stories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  media_path VARCHAR(255) NOT NULL,
  media_type VARCHAR(20) NOT NULL DEFAULT 'image',
  caption TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  deleted_at DATETIME NULL,
  KEY idx_storyprog_user_created (user_id, created_at),
  KEY idx_storyprog_expires (expires_at),
  CONSTRAINT fk_storyprog_user FOREIGN KEY (user_id) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS storyprog_views (
  id INT AUTO_INCREMENT PRIMARY KEY,
  story_id INT NOT NULL,
  viewer_id INT NOT NULL,
  viewed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_story_view (story_id, viewer_id),
  KEY idx_story_views_story (story_id),
  KEY idx_story_views_viewer (viewer_id),
  CONSTRAINT fk_storyprog_views_story FOREIGN KEY (story_id) REFERENCES storyprog_stories(id) ON DELETE CASCADE,
  CONSTRAINT fk_storyprog_views_viewer FOREIGN KEY (viewer_id) REFERENCES user(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

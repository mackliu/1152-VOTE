-- =========================================================
-- 投票系統 資料庫建置腳本(MariaDB 10.4+)
-- 說明文件:docs/03-資料表設計.md
-- =========================================================

CREATE DATABASE IF NOT EXISTS `vote`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `vote`;

SET NAMES utf8mb4;
SET time_zone = '+08:00';

-- ---------------------------------------------------------
-- 1. users 使用者(會員 + 管理者)
-- ---------------------------------------------------------
CREATE TABLE `users` (
  `id`            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `account`       VARCHAR(30)      NOT NULL COMMENT '登入帳號,英數字與底線 4-30 字',
  `email`         VARCHAR(100)     NOT NULL,
  `password_hash` VARCHAR(255)     NOT NULL COMMENT 'password_hash() 產生',
  `nickname`      VARCHAR(30)      NOT NULL COMMENT '顯示名稱',
  `role`          ENUM('member','admin') NOT NULL DEFAULT 'member',
  `is_active`     TINYINT(1)       NOT NULL DEFAULT 1 COMMENT '0 = 停用,不可登入',
  `last_login_at` DATETIME         NULL,
  `created_at`    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_account` (`account`),
  UNIQUE KEY `uk_users_email`   (`email`)
) ENGINE=InnoDB COMMENT='使用者';

-- ---------------------------------------------------------
-- 2. polls 投票主題
-- ---------------------------------------------------------
CREATE TABLE `polls` (
  `id`                INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `title`             VARCHAR(150)     NOT NULL,
  `description`       TEXT             NULL,
  `access_type`       ENUM('public','member') NOT NULL DEFAULT 'public'
                      COMMENT 'public = 免登入可投;member = 需登入會員',
  `choice_type`       ENUM('single','multiple') NOT NULL DEFAULT 'single',
  `max_choices`       TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '單選固定為 1',
  `result_visibility` ENUM('always','after_vote','after_end','admin_only') NOT NULL DEFAULT 'always',
  `guest_ip_limit`    SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '免登入時同 IP 最多票數,0 = 不限',
  `status`            ENUM('draft','published','unpublished') NOT NULL DEFAULT 'draft',
  `start_at`          DATETIME         NULL COMMENT 'NULL = 上架即開始',
  `end_at`            DATETIME         NULL COMMENT 'NULL = 不自動結束',
  `created_by`        INT UNSIGNED     NOT NULL,
  `updated_by`        INT UNSIGNED     NULL,
  `created_at`        DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_polls_status_period` (`status`, `start_at`, `end_at`),
  CONSTRAINT `fk_polls_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_polls_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`),
  CONSTRAINT `ck_polls_max_choices` CHECK (`max_choices` >= 1),
  CONSTRAINT `ck_polls_period` CHECK (`start_at` IS NULL OR `end_at` IS NULL OR `start_at` < `end_at`)
) ENGINE=InnoDB COMMENT='投票主題';

-- ---------------------------------------------------------
-- 3. poll_options 投票選項
-- ---------------------------------------------------------
CREATE TABLE `poll_options` (
  `id`          INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  `poll_id`     INT UNSIGNED      NOT NULL,
  `label`       VARCHAR(100)      NOT NULL,
  `sort_order`  SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_options_poll_sort` (`poll_id`, `sort_order`),
  CONSTRAINT `fk_options_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='投票選項';

-- ---------------------------------------------------------
-- 4. ballots 選票(一人一次投票行為一筆)
-- ---------------------------------------------------------
CREATE TABLE `ballots` (
  `id`          BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `poll_id`     INT UNSIGNED      NOT NULL,
  `user_id`     INT UNSIGNED      NULL COMMENT '已登入者填入;訪客為 NULL',
  `voter_token` CHAR(64)          NULL COMMENT '瀏覽器 Cookie 識別碼',
  `ip_address`  VARCHAR(45)       NOT NULL COMMENT '支援 IPv6 長度',
  `user_agent`  VARCHAR(255)      NULL,
  `created_at`  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  -- 防重複投票的最終保證(MariaDB 唯一索引允許多個 NULL)
  UNIQUE KEY `uk_ballots_poll_user`  (`poll_id`, `user_id`),
  UNIQUE KEY `uk_ballots_poll_token` (`poll_id`, `voter_token`),
  KEY `idx_ballots_poll_ip`      (`poll_id`, `ip_address`),
  KEY `idx_ballots_user_created` (`user_id`, `created_at`),
  CONSTRAINT `fk_ballots_poll` FOREIGN KEY (`poll_id`) REFERENCES `polls` (`id`),
  CONSTRAINT `fk_ballots_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `ck_ballots_identity` CHECK (`user_id` IS NOT NULL OR `voter_token` IS NOT NULL)
) ENGINE=InnoDB COMMENT='選票';

-- ---------------------------------------------------------
-- 5. ballot_items 選票內容(選了哪些選項)
-- ---------------------------------------------------------
CREATE TABLE `ballot_items` (
  `ballot_id`  BIGINT UNSIGNED NOT NULL,
  `option_id`  INT UNSIGNED    NOT NULL,
  PRIMARY KEY (`ballot_id`, `option_id`),
  KEY `idx_items_option` (`option_id`),
  CONSTRAINT `fk_items_ballot` FOREIGN KEY (`ballot_id`) REFERENCES `ballots` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_items_option` FOREIGN KEY (`option_id`) REFERENCES `poll_options` (`id`)
) ENGINE=InnoDB COMMENT='選票內容';

-- ---------------------------------------------------------
-- 6. admin_logs 管理者操作紀錄(延伸功能)
-- ---------------------------------------------------------
CREATE TABLE `admin_logs` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id`    INT UNSIGNED    NOT NULL,
  `action`      VARCHAR(30)     NOT NULL COMMENT 'poll_create / poll_update / poll_publish / poll_unpublish / poll_delete / user_disable ...',
  `target_type` VARCHAR(20)     NOT NULL COMMENT 'poll / user',
  `target_id`   INT UNSIGNED    NOT NULL,
  `detail`      TEXT            NULL COMMENT '變更內容摘要(JSON 字串)',
  `ip_address`  VARCHAR(45)     NOT NULL,
  `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_logs_target`  (`target_type`, `target_id`),
  KEY `idx_logs_created` (`created_at`),
  CONSTRAINT `fk_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB COMMENT='管理者操作紀錄';

-- =========================================================
-- 初始資料
-- =========================================================

-- 預設管理者:帳號 admin / 密碼 admin1234(部署後請立即修改密碼)
INSERT INTO `users` (`account`, `email`, `password_hash`, `nickname`, `role`) VALUES
('admin', 'admin@example.com', '$2y$10$OGDnoH7YrwK4bwdlw5ojmOsgMeksnkpaIoQot0yIesp9enL9/0KX2', '系統管理員', 'admin');

-- 範例投票(開發測試用,正式環境可刪除)
INSERT INTO `polls` (`title`, `description`, `access_type`, `choice_type`, `max_choices`, `result_visibility`, `status`, `start_at`, `end_at`, `created_by`) VALUES
('期末聚餐要吃什麼?', '請選出你最想吃的料理,票數最高者為本學期聚餐地點。', 'public', 'single', 1, 'always', 'published', NOW(), DATE_ADD(NOW(), INTERVAL 14 DAY), 1),
('最常使用的程式語言', '最多可選 3 項。', 'member', 'multiple', 3, 'after_vote', 'published', NOW(), NULL, 1);

INSERT INTO `poll_options` (`poll_id`, `label`, `sort_order`) VALUES
(1, '火鍋', 1), (1, '燒肉', 2), (1, '義大利麵', 3), (1, '日式料理', 4),
(2, 'PHP', 1), (2, 'JavaScript', 2), (2, 'Python', 3), (2, 'Java', 4), (2, 'C#', 5);

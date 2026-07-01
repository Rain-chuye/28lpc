-- Feature: Announcement Management System

CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL DEFAULT '',
    content TEXT NOT NULL,
    type ENUM('popup', 'marquee', 'both') NOT NULL DEFAULT 'both',
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    show_on_login TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default announcement
INSERT IGNORE INTO announcements (id, title, content, type, is_enabled, show_on_login) VALUES
(1, '东爷公告', '欢迎来到东爷国际！谨防近期有诈骗犯冒充上分客服来骗分       上分前要么先联系客服要么直接加唯一客服微信官方客服微信号:xf_091016    旺旺:374435314', 'both', 1, 1);

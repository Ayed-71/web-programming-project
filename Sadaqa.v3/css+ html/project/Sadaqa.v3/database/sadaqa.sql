-- Sadaqa database. Import this file once in phpMyAdmin (Import tab).
-- Warning: importing it again deletes all data and starts fresh.

DROP DATABASE IF EXISTS sadaqa;
CREATE DATABASE sadaqa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sadaqa;
SET NAMES utf8mb4;

CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL UNIQUE,
    image VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE campaigns (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NULL,
    category_id INT NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    goal        DECIMAL(12,2) NOT NULL,
    status      ENUM('pending', 'active', 'inactive') NOT NULL DEFAULT 'pending',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

-- One row per checkout
CREATE TABLE donations (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT NULL,
    total             DECIMAL(12,2) NOT NULL,
    stripe_session_id VARCHAR(255) NULL UNIQUE,
    created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- One row per cart line inside a checkout
CREATE TABLE donation_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    donation_id INT NOT NULL,
    campaign_id INT NOT NULL,
    amount      DECIMAL(12,2) NOT NULL,
    quantity    INT NOT NULL DEFAULT 1,
    FOREIGN KEY (donation_id) REFERENCES donations(id) ON DELETE CASCADE,
    FOREIGN KEY (campaign_id) REFERENCES campaigns(id)
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(190) NOT NULL,
    phone      VARCHAR(20) NOT NULL,
    message    TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Demo admin account: admin@sadaqa.test / Admin@12345
INSERT INTO users (id, email, password_hash, role) VALUES
(1, 'admin@sadaqa.test', '$2y$10$BW/2XF8ivxE2ogy2La9PredCgQKZED2YvLuSCxQXQ.Qp5JBdNTeoy', 'admin');

INSERT INTO categories (id, name, image) VALUES
(1, 'توفير الطعام للمساكين', 'food.png'),
(2, 'ساعد مريضًا', 'medical.png'),
(3, 'كفالة حجاج', 'hajj.png'),
(4, 'كفالة يتيم', 'orphan.png'),
(5, 'بناء آبار', 'well.png'),
(6, 'ترميم مساجد', 'mosque.png'),
(7, 'سقيا ماء', 'water.png');

INSERT INTO campaigns (id, user_id, category_id, title, description, goal, status) VALUES
(1, 1, 6, 'حملة بناء مسجد الغفران', 'ساهم معنا في بناء بيت من بيوت الله، المسجد يخدم منطقة نائية ويحتاج لتكاتف الجميع لاكتماله.', 50000, 'active'),
(2, 1, 7, 'توفير برادات ماء للمدارس', 'ساهم في توفير ماء بارد للطلاب في المدارس.', 15000, 'active'),
(3, 1, 1, 'سلة رمضان الغذائية', 'ساهم في توفير سلال غذائية للأسر المحتاجة في رمضان.', 30000, 'active'),
(4, 1, 4, 'كفالة 25 يتيماً', 'كفالة خمسة وعشرين يتيماً.', 18000, 'pending'),
(5, 1, 2, 'دعم علاج مرضى الكلى', 'دعم تكاليف علاج مرضى الكلى.', 22000, 'pending'),
(6, 1, 3, 'إعانة 10 حجاج', 'إعانة عشرة حجاج على أداء الفريضة.', 40000, 'pending'),
(7, 1, 5, 'حفر بئر في قرية نائية', 'حفر بئر يخدم أهالي قرية نائية.', 35000, 'inactive'),
(8, 1, 6, 'صيانة مسجد الحي القديم', 'أعمال صيانة لمسجد الحي القديم.', 12000, 'inactive');

-- Sample donation so the mosque campaign starts at 20,000 collected, like the original design
INSERT INTO donations (id, user_id, total) VALUES (1, NULL, 20000);
INSERT INTO donation_items (donation_id, campaign_id, amount, quantity) VALUES (1, 1, 20000, 1);

DROP DATABASE IF EXISTS taskforce;
CREATE DATABASE taskforce
  DEFAULT CHARACTER SET utf8
  DEFAULT COLLATE utf8_general_ci;

USE taskforce;

DROP TABLE IF EXISTS users;
CREATE TABLE users
(
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(64)  NOT NULL,
  email      VARCHAR(64)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS statuses;
CREATE TABLE statuses
(
  id   INT UNSIGNED       NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(64) UNIQUE NOT NULL
);

DROP TABLE IF EXISTS categories;
CREATE TABLE categories
(
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon VARCHAR(256) NOT NULL,
  name VARCHAR(64)  NOT NULL
);

DROP TABLE IF EXISTS cities;
CREATE TABLE cities
(
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  lat  FLOAT NOT NULL,
  `long`  FLOAT NOT NULL,
  name VARCHAR(64)  NOT NULL UNIQUE
);

DROP TABLE IF EXISTS user_settings;
CREATE TABLE user_settings
(
  id                           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id                      INT UNSIGNED NOT NULL,
  city_id                      INT UNSIGNED NOT NULL,
  birthday                     DATE,
  avatar_path                  VARCHAR(255),
  phone                        CHAR(11),
  telegram                     VARCHAR(64),
  completed_tasks              SMALLINT unsigned DEFAULT 0,
  failed_tasks                 SMALLINT unsigned DEFAULT 0,
  show_contacts_only_to_client BOOL              DEFAULT 0,
  is_executor                  BOOL              DEFAULT 0,
  FOREIGN KEY (city_id) REFERENCES cities (id),
  FOREIGN KEY (user_id) REFERENCES users (id)
);

DROP TABLE IF EXISTS user_specializations;
CREATE TABLE user_specializations
(
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (category_id) REFERENCES categories (id)
);

DROP TABLE IF EXISTS tasks;
CREATE TABLE tasks
(
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(64)  NOT NULL,
  description  TEXT         NOT NULL,
  category_id  INT UNSIGNED NOT NULL,
  deadline     DATE,
  budget       INT UNSIGNED,
  status_id    INT UNSIGNED NOT NULL,
  client_id    INT UNSIGNED NOT NULL,
  executor_id  INT UNSIGNED,
  city_id      INT UNSIGNED,
  location_lat FLOAT,
  location_lon FLOAT,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (status_id) REFERENCES statuses (id),
  FOREIGN KEY (client_id) REFERENCES users (id),
  FOREIGN KEY (executor_id) REFERENCES users (id),
  FOREIGN KEY (category_id) REFERENCES categories (id),
  FOREIGN KEY (city_id) REFERENCES cities (id)
);

DROP TABLE IF EXISTS files;
CREATE TABLE files
(
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(64)  NOT NULL,
  path       VARCHAR(255) NOT NULL UNIQUE,
  user_id    INT UNSIGNED NULL,
  task_id    INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users (id),
  FOREIGN KEY (task_id) REFERENCES tasks (id)
);

DROP TABLE IF EXISTS replies;
CREATE TABLE replies
(
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  comment      TEXT,
  task_id      INT UNSIGNED NULL,
  executor_id  INT UNSIGNED NULL,
  bid_price    INT UNSIGNED,
  is_confirmed TINYINT(1) UNSIGNED DEFAULT 0,
  created_at   TIMESTAMP           DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (executor_id) REFERENCES users (id),
  FOREIGN KEY (task_id) REFERENCES tasks (id)
);

DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews
(
  id      INT UNSIGNED        NOT NULL AUTO_INCREMENT PRIMARY KEY,
  task_id INT UNSIGNED,
  comment TEXT                NOT NULL,
  score   TINYINT(1) UNSIGNED NOT NULL,
  FOREIGN KEY (task_id) REFERENCES tasks (id)
);






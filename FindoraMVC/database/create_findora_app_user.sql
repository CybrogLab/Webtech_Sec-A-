-- Run this file in phpMyAdmin while signed in with a MySQL administrator account.
-- It creates one dedicated local application account used by all four modules.
-- Keep this password in sync with config/db.php if you decide to change it.

CREATE USER IF NOT EXISTS 'findora_app'@'127.0.0.1'
  IDENTIFIED BY 'FindoraLocal@2026!';
ALTER USER 'findora_app'@'127.0.0.1'
  IDENTIFIED BY 'FindoraLocal@2026!';

CREATE USER IF NOT EXISTS 'findora_app'@'localhost'
  IDENTIFIED BY 'FindoraLocal@2026!';
ALTER USER 'findora_app'@'localhost'
  IDENTIFIED BY 'FindoraLocal@2026!';

GRANT SELECT, INSERT, UPDATE, DELETE
  ON lost_and_found_db.* TO 'findora_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE
  ON lost_and_found_db.* TO 'findora_app'@'localhost';

FLUSH PRIVILEGES;

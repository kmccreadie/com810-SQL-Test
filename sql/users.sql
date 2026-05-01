CREATE USER IF NOT EXISTS 'sql_practice_app'@'localhost' IDENTIFIED BY 'change_app_password';
CREATE USER IF NOT EXISTS 'sql_practice_app'@'127.0.0.1' IDENTIFIED BY 'change_app_password';
CREATE USER IF NOT EXISTS 'sql_practice_ro'@'localhost' IDENTIFIED BY 'change_readonly_password';
CREATE USER IF NOT EXISTS 'sql_practice_ro'@'127.0.0.1' IDENTIFIED BY 'change_readonly_password';

GRANT SELECT, INSERT, UPDATE, DELETE ON sql_practice_app.* TO 'sql_practice_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON sql_practice_app.* TO 'sql_practice_app'@'127.0.0.1';

GRANT SELECT ON sql_practice_sample.* TO 'sql_practice_ro'@'localhost';
GRANT SELECT ON sql_practice_sample.* TO 'sql_practice_ro'@'127.0.0.1';

FLUSH PRIVILEGES;

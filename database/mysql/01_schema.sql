-- MetaLink Vision accounts: table + stored procedures (MySQL 8.4).
-- Docker runs this once, on the first start of the mysql service (docker-entrypoint-initdb.d).
-- To run it by hand:  mysql -h 127.0.0.1 -u metalink -p metalink < database/mysql/01_schema.sql
--
-- Passwords are never stored or sent to MySQL in plain text: Laravel hashes them with
-- Argon2id (one-way, salted) and only the hash is stored here. Login fetches the hash
-- and Laravel checks the typed password against it.

CREATE TABLE IF NOT EXISTS mv_users (
    user_id        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name      VARCHAR(120)  NOT NULL,
    email          VARCHAR(254)  NOT NULL,
    company        VARCHAR(160)  NULL,
    password_hash  VARCHAR(255)  NOT NULL,   -- Argon2id hash ($argon2id$...)
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at  TIMESTAMP NULL,
    UNIQUE KEY mv_users_email_uq (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;  -- same collation as the procedures' parameters

DROP PROCEDURE IF EXISTS mv_register_user;
DROP PROCEDURE IF EXISTS mv_login_user;
DROP PROCEDURE IF EXISTS mv_record_login;
DROP PROCEDURE IF EXISTS mv_update_password_hash;
DROP PROCEDURE IF EXISTS mv_get_user;

DELIMITER //

-- Returns one row: status ('OK' | 'EMAIL_TAKEN'), user_id
CREATE PROCEDURE mv_register_user(
    IN p_full_name     VARCHAR(120),
    IN p_email         VARCHAR(254),
    IN p_company       VARCHAR(160),
    IN p_password_hash VARCHAR(255)
)
BEGIN
    DECLARE v_email VARCHAR(254) DEFAULT LOWER(TRIM(p_email));

    IF EXISTS (SELECT 1 FROM mv_users WHERE email = v_email) THEN
        SELECT 'EMAIL_TAKEN' AS status, NULL AS user_id;
    ELSE
        INSERT INTO mv_users (full_name, email, company, password_hash)
        VALUES (TRIM(p_full_name), v_email, NULLIF(TRIM(p_company), ''), p_password_hash);

        SELECT 'OK' AS status, LAST_INSERT_ID() AS user_id;
    END IF;
END //

-- Login lookup. Returns one row (user_id, full_name, password_hash) or no rows.
CREATE PROCEDURE mv_login_user(IN p_email VARCHAR(254))
BEGIN
    SELECT user_id, full_name, password_hash
      FROM mv_users WHERE email = LOWER(TRIM(p_email)) LIMIT 1;
END //

-- Stamps a successful login.
CREATE PROCEDURE mv_record_login(IN p_user_id BIGINT UNSIGNED)
BEGIN
    UPDATE mv_users SET last_login_at = CURRENT_TIMESTAMP WHERE user_id = p_user_id;
END //

-- Replaces a hash (used when hashing settings get stronger and an old hash is upgraded at login).
CREATE PROCEDURE mv_update_password_hash(IN p_user_id BIGINT UNSIGNED, IN p_password_hash VARCHAR(255))
BEGIN
    UPDATE mv_users SET password_hash = p_password_hash WHERE user_id = p_user_id;
END //

-- Returns the account row (no password), or no rows
CREATE PROCEDURE mv_get_user(IN p_user_id BIGINT UNSIGNED)
BEGIN
    SELECT full_name, email, company, DATE_FORMAT(created_at, '%d %b %Y') AS created
      FROM mv_users WHERE user_id = p_user_id;
END //

DELIMITER ;

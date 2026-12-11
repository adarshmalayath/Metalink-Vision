-- MetaLink Vision accounts: table + stored procedures (MySQL 8.4).
-- Docker runs this once, on the first start of the mysql service (docker-entrypoint-initdb.d).
-- To run it by hand:  mysql -h 127.0.0.1 -u metalink -p metalink < database/mysql/01_schema.sql
--
-- Passwords are encrypted with AES-256-CBC (random 16-byte IV per password, stored as IV || ciphertext).
-- The 32-byte key comes from the app's .env (AUTH_AES_KEY, 64 hex chars) on every call; it is never stored here.

CREATE TABLE IF NOT EXISTS mv_users (
    user_id        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name      VARCHAR(120)  NOT NULL,
    email          VARCHAR(254)  NOT NULL,
    company        VARCHAR(160)  NULL,
    password_enc   VARBINARY(512) NOT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at  TIMESTAMP NULL,
    UNIQUE KEY mv_users_email_uq (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;  -- same collation as the procedures' parameters

DROP PROCEDURE IF EXISTS mv_register_user;
DROP PROCEDURE IF EXISTS mv_login_user;
DROP PROCEDURE IF EXISTS mv_get_user;

DELIMITER //

-- Returns one row: status ('OK' | 'EMAIL_TAKEN'), user_id
CREATE PROCEDURE mv_register_user(
    IN p_full_name VARCHAR(120),
    IN p_email     VARCHAR(254),
    IN p_company   VARCHAR(160),
    IN p_password  VARCHAR(255),
    IN p_key_hex   CHAR(64)
)
BEGIN
    DECLARE v_iv VARBINARY(16);
    DECLARE v_email VARCHAR(254) DEFAULT LOWER(TRIM(p_email));

    IF p_key_hex IS NULL OR p_key_hex NOT REGEXP '^[0-9a-fA-F]{64}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'AES-256 key must be 64 hex characters';
    END IF;

    IF EXISTS (SELECT 1 FROM mv_users WHERE email = v_email) THEN
        SELECT 'EMAIL_TAKEN' AS status, NULL AS user_id;
    ELSE
        SET SESSION block_encryption_mode = 'aes-256-cbc';
        SET v_iv = RANDOM_BYTES(16);

        INSERT INTO mv_users (full_name, email, company, password_enc)
        VALUES (TRIM(p_full_name), v_email, NULLIF(TRIM(p_company), ''),
                CONCAT(v_iv, AES_ENCRYPT(CONVERT(p_password USING utf8mb4), UNHEX(p_key_hex), v_iv)));

        SELECT 'OK' AS status, LAST_INSERT_ID() AS user_id;
    END IF;
END //

-- Returns one row: status ('OK' | 'INVALID'), user_id, full_name
CREATE PROCEDURE mv_login_user(
    IN p_email    VARCHAR(254),
    IN p_password VARCHAR(255),
    IN p_key_hex  CHAR(64)
)
BEGIN
    DECLARE v_id BIGINT UNSIGNED;
    DECLARE v_name VARCHAR(120);
    DECLARE v_enc VARBINARY(512);

    IF p_key_hex IS NULL OR p_key_hex NOT REGEXP '^[0-9a-fA-F]{64}$' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'AES-256 key must be 64 hex characters';
    END IF;

    SELECT user_id, full_name, password_enc INTO v_id, v_name, v_enc
      FROM mv_users WHERE email = LOWER(TRIM(p_email)) LIMIT 1;

    SET SESSION block_encryption_mode = 'aes-256-cbc';

    IF v_id IS NOT NULL
       AND AES_DECRYPT(SUBSTRING(v_enc, 17), UNHEX(p_key_hex), SUBSTRING(v_enc, 1, 16))
           = CAST(CONVERT(p_password USING utf8mb4) AS BINARY) THEN
        UPDATE mv_users SET last_login_at = CURRENT_TIMESTAMP WHERE user_id = v_id;
        SELECT 'OK' AS status, v_id AS user_id, v_name AS full_name;
    ELSE
        SELECT 'INVALID' AS status, NULL AS user_id, NULL AS full_name;
    END IF;
END //

-- Returns the account row (no password), or no rows
CREATE PROCEDURE mv_get_user(IN p_user_id BIGINT UNSIGNED)
BEGIN
    SELECT full_name, email, company, DATE_FORMAT(created_at, '%d %b %Y') AS created
      FROM mv_users WHERE user_id = p_user_id;
END //

DELIMITER ;

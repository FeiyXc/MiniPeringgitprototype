-- 05_email_verification.sql
-- Adds email verification to member accounts. Safe to run more than once.
-- Existing members are marked as verified so they can still log in.

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'customer' AND COLUMN_NAME = 'EmailVerified');
SET @sql := IF(@has = 0, 'ALTER TABLE `customer`
    ADD COLUMN `EmailVerified` tinyint(1) NOT NULL DEFAULT 0,
    ADD COLUMN `VerifyTokenHash` char(64) DEFAULT NULL,
    ADD COLUMN `VerifyExpires` datetime DEFAULT NULL,
    ADD COLUMN `VerifySentAt` datetime DEFAULT NULL,
    ADD KEY `idx_verify_token` (`VerifyTokenHash`)', 'SELECT "email verification columns already exist"');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- Only on the very first run: everyone who already has an account counts as verified.
SET @sql := IF(@has = 0, 'UPDATE `customer` SET `EmailVerified` = 1', 'SELECT "no change to existing members"');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

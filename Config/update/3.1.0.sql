-- Input types, required options, proportional surcharges, choices and attached files.
-- Every statement can be played again: a column, a table or a key already there is left alone.
SET FOREIGN_KEY_CHECKS = 0;

-- Missing on a shop that comes from the 2.0.3 of the Thelia 2 line, which never played Config/update/2.0.3.sql.
SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_product' AND COLUMN_NAME = 'is_customizable'),
    'DO 0',
    'ALTER TABLE `option_product` ADD COLUMN `is_customizable` TINYINT(1) DEFAULT 0 NOT NULL AFTER `product_id`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_product' AND COLUMN_NAME = 'input_type'),
    'DO 0',
    'ALTER TABLE `option_product` ADD COLUMN `input_type` VARCHAR(20) AFTER `is_customizable`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_product' AND COLUMN_NAME = 'is_required'),
    'DO 0',
    'ALTER TABLE `option_product` ADD COLUMN `is_required` TINYINT(1) DEFAULT 0 NOT NULL AFTER `input_type`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_product' AND COLUMN_NAME = 'price_type'),
    'DO 0',
    'ALTER TABLE `option_product` ADD COLUMN `price_type` VARCHAR(10) DEFAULT ''fixed'' NOT NULL AFTER `is_required`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_product' AND COLUMN_NAME = 'percentage'),
    'DO 0',
    'ALTER TABLE `option_product` ADD COLUMN `percentage` DECIMAL(16,6) DEFAULT 0.000000 NOT NULL AFTER `price_type`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

CREATE TABLE IF NOT EXISTS `option_choice`
(
    `id` INTEGER NOT NULL AUTO_INCREMENT,
    `option_id` INTEGER NOT NULL,
    `surcharge` DECIMAL(16,6) DEFAULT 0.000000 NOT NULL,
    `position` INTEGER DEFAULT 0 NOT NULL,
    PRIMARY KEY (`id`),
    INDEX `fi_option_choice_option_id` (`option_id`),
    CONSTRAINT `fk_option_choice_option_id`
        FOREIGN KEY (`option_id`)
        REFERENCES `option_product` (`id`)
        ON UPDATE RESTRICT
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `option_choice_i18n`
(
    `id` INTEGER NOT NULL,
    `locale` VARCHAR(5) DEFAULT 'en_US' NOT NULL,
    `title` VARCHAR(255),
    PRIMARY KEY (`id`,`locale`),
    CONSTRAINT `option_choice_i18n_fk_ceabd2`
        FOREIGN KEY (`id`)
        REFERENCES `option_choice` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `option_file`
(
    `id` INTEGER NOT NULL AUTO_INCREMENT,
    `token` CHAR(64) NOT NULL,
    `option_id` INTEGER,
    `original_name` VARCHAR(255) NOT NULL,
    `stored_name` VARCHAR(64) NOT NULL,
    `mime_type` VARCHAR(127) NOT NULL,
    `size` INTEGER DEFAULT 0 NOT NULL,
    `sender` CHAR(64),
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE INDEX `option_file_token_UNIQUE` (`token`),
    INDEX `idx_option_file_sender` (`sender`),
    INDEX `fi_option_file_option_id` (`option_id`),
    CONSTRAINT `fk_option_file_option_id`
        FOREIGN KEY (`option_id`)
        REFERENCES `option_product` (`id`)
        ON UPDATE RESTRICT
        ON DELETE SET NULL
) ENGINE=InnoDB;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_cart_item_order_product' AND COLUMN_NAME = 'option_file_id'),
    'DO 0',
    'ALTER TABLE `option_cart_item_order_product` ADD COLUMN `option_file_id` INTEGER AFTER `customization_data`'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET @option_ddl = IF(
    EXISTS(SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'option_cart_item_order_product' AND CONSTRAINT_NAME = 'fk_option_cart_item_order_product_ofid'),
    'DO 0',
    'ALTER TABLE `option_cart_item_order_product` ADD INDEX `fi_option_cart_item_order_product_ofid` (`option_file_id`), ADD CONSTRAINT `fk_option_cart_item_order_product_ofid` FOREIGN KEY (`option_file_id`) REFERENCES `option_file` (`id`) ON DELETE SET NULL'
);
PREPARE option_statement FROM @option_ddl;
EXECUTE option_statement;
DEALLOCATE PREPARE option_statement;

SET FOREIGN_KEY_CHECKS = 1;

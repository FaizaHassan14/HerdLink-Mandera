-- HerdLink Mandera — database/schema.sql
-- Load first, then database/seed.sql.
-- Fresh XAMPP: phpMyAdmin > Import > choose this file, then seed.sql.
-- MySQL root, no password.

CREATE DATABASE IF NOT EXISTS herdlink
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE herdlink;

-- Herders: the pastoralist families who own the animals.
CREATE TABLE IF NOT EXISTS herders (
    herder_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name   VARCHAR(100) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    village     VARCHAR(100) NOT NULL,
    sub_county  VARCHAR(100) NOT NULL,
    PRIMARY KEY (herder_id)
) ENGINE=InnoDB;

-- Grazing routes: the paths herds follow between water and pasture.
CREATE TABLE IF NOT EXISTS grazing_routes (
    route_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    route_name   VARCHAR(100) NOT NULL,
    start_point  VARCHAR(100) NOT NULL,
    end_point    VARCHAR(100) NOT NULL,
    distance_km  DECIMAL(6,2) NOT NULL,
    water_points INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (route_id)
) ENGINE=InnoDB;

-- Animals: each animal belongs to one herder (foreign key).
-- This is the main table: 14 rows in seed.sql.
CREATE TABLE IF NOT EXISTS animals (
    animal_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    herder_id     INT UNSIGNED NOT NULL,
    tag_no        VARCHAR(20)  NOT NULL,
    species       VARCHAR(20)  NOT NULL,
    breed         VARCHAR(100) NOT NULL,
    age_years     INT UNSIGNED NOT NULL,
    sex           VARCHAR(10)  NOT NULL,
    health_status VARCHAR(30)  NOT NULL,
    value_kes     INT UNSIGNED NOT NULL,
    PRIMARY KEY (animal_id),
    UNIQUE KEY uk_tag_no (tag_no),
    CONSTRAINT fk_animals_herder
        FOREIGN KEY (herder_id) REFERENCES herders (herder_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

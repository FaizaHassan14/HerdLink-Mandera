-- HerdLink Mandera — database/seed.sql
-- Load AFTER database/schema.sql. Fresh XAMPP, MySQL root, no password.
USE herdlink;

-- 6 herders from Mandera County.
INSERT INTO herders (herder_id, full_name, phone, village, sub_county) VALUES
(1, 'Ahmed Mohamed Hassan', '0712345678', 'Mandera Town', 'Mandera East'),
(2, 'Fatuma Ali Noor', '0722345678', 'El Wak', 'Mandera South'),
(3, 'Hussein Abdi Ibrahim', '0733456789', 'Rhamu', 'Mandera North'),
(4, 'Amina Yusuf Aden', '0744567890', 'Takaba', 'Mandera West'),
(5, 'Mohamed Osman Bare', '0755678901', 'Banisa', 'Banisa'),
(6, 'Halima Hassan Gedi', '0766789012', 'Lafey', 'Lafey');

-- 6 grazing routes.
INSERT INTO grazing_routes (route_id, route_name, start_point, end_point, distance_km, water_points) VALUES
(1, 'Dawa River Route', 'Mandera Town', 'Rhamu', 85.50, 4),
(2, 'El Wak Pasture Trail', 'El Wak', 'Wargadud', 42.00, 3),
(3, 'Takaba Hills Route', 'Takaba', 'Banisa', 68.25, 2),
(4, 'Lafey Border Route', 'Lafey', 'Damasa', 55.00, 3),
(5, 'Rhamu River Route', 'Rhamu', 'Mandera Town', 85.50, 4),
(6, 'Shimbir Fatuma Route', 'Mandera Town', 'El Wak', 110.75, 5);

-- 14 animals: camels, cattle, goats and sheep.
INSERT INTO animals (animal_id, herder_id, tag_no, species, breed, age_years, sex, health_status, value_kes) VALUES
(1, 1, 'HL-001', 'Camel', 'Somali Camel', 6, 'Female', 'Healthy', 120000),
(2, 1, 'HL-002', 'Camel', 'Somali Camel', 4, 'Male', 'Healthy', 95000),
(3, 1, 'HL-003', 'Cattle', 'Boran', 5, 'Female', 'Healthy', 85000),
(4, 2, 'HL-004', 'Goat', 'Galla Goat', 2, 'Female', 'Healthy', 12000),
(5, 2, 'HL-005', 'Goat', 'Galla Goat', 3, 'Male', 'Healthy', 14000),
(6, 2, 'HL-006', 'Sheep', 'Blackhead Persian', 2, 'Female', 'Under treatment', 9000),
(7, 3, 'HL-007', 'Camel', 'Somali Camel', 8, 'Male', 'Healthy', 135000),
(8, 3, 'HL-008', 'Cattle', 'Boran', 3, 'Male', 'Healthy', 70000),
(9, 3, 'HL-009', 'Cattle', 'Sahiwal', 4, 'Female', 'Sick', 65000),
(10, 4, 'HL-010', 'Goat', 'Small East African Goat', 1, 'Female', 'Healthy', 8000),
(11, 4, 'HL-011', 'Sheep', 'Red Maasai Sheep', 3, 'Male', 'Healthy', 11000),
(12, 5, 'HL-012', 'Camel', 'Somali Camel', 5, 'Female', 'Healthy', 110000),
(13, 5, 'HL-013', 'Goat', 'Galla Goat', 2, 'Male', 'Healthy', 13000),
(14, 6, 'HL-014', 'Sheep', 'Blackhead Persian', 4, 'Female', 'Healthy', 10000);

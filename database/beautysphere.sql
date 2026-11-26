CREATE DATABASE IF NOT EXISTS beautysphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE beautysphere;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    role ENUM('customer', 'employee', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'placeholder.svg',
    stock INT NOT NULL DEFAULT 0,
    rating DECIMAL(2, 1) NOT NULL DEFAULT 4.5,
    sales_count INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_status ENUM('unpaid', 'paid', 'failed') NOT NULL DEFAULT 'unpaid',
    payment_method VARCHAR(50) DEFAULT 'esewa',
    transaction_uuid VARCHAR(64) DEFAULT NULL,
    esewa_ref VARCHAR(100) DEFAULT NULL,
    shipping_name VARCHAR(200) NOT NULL,
    shipping_phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT INTO categories (name, slug) VALUES
('Skincare', 'skincare'),
('Makeup', 'makeup'),
('Haircare', 'haircare'),
('Fragrance', 'fragrance'),
('Personal Care', 'personal-care'),
('Beauty Tools', 'beauty-tools');

INSERT INTO users (email, password, first_name, last_name, phone, role) VALUES
('admin@beautysphere.com', '$2y$10$HBO93Y6kd5GQrurTYEXT7OpCmjB1jeLd1pXn1h9blSCtYvnGA5qKm', 'Admin', 'User', '9800000001', 'admin'),
('employee@beautysphere.com', '$2y$10$oSpGUHtTWRgOGi9ekb27meUPHdVyt6ZQk1dV6Zzo1Ol/BytxfCC5m', 'Employee', 'User', '9800000002', 'employee');
INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN)',
    'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN) imported from Beautysphere.',
    295.00,
    'lakme_sun_expert_spf_50_pa_ultra_matte_lotion_50ml_in.jpg',
    10
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Pilgrim 3% Redensyl & 4% Anagain Advanced Hair Growth Serum - 50ml',
    'Pilgrim 3% Redensyl & 4% Anagain Advanced Hair Growth Serum - 50ml imported from Beautysphere.',
    1217.00,
    'pilgrim_3_redensyl_4_anagain_advanced_hair_growth_serum_50ml.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 100ml (IN)',
    'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 100ml (IN) imported from Beautysphere.',
    500.00,
    'lakme_sun_expert_spf_50_pa_ultra_matte_lotion_100ml_in.jpg',
    11
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    6,
    'Mamaearth Rice Water Combo',
    'Mamaearth Rice Water Combo imported from Beautysphere.',
    1996.00,
    'mamaearth_rice_water_combo.jpg',
    12
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Buy Plum BodyLovin\' Vanilla Caramello Eau De Parfum 50ml  and get Plum body lovin\' vanilla caramello body lotion 90 ml For free',
    'Buy Plum BodyLovin\' Vanilla Caramello Eau De Parfum 50ml  and get Plum body lovin\' vanilla caramello body lotion 90 ml For free imported from Beautysphere.',
    1223.00,
    'buy_plum_bodylovin_vanilla_caramello_eau_de_parfum_50ml_and_get_plum_body_lovin_.jpg',
    26
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Buy Uv Doux Silicon Sunscreen Gel (100gm) and get a Uv Doux Face Cleanser FREE',
    'Buy Uv Doux Silicon Sunscreen Gel (100gm) and get a Uv Doux Face Cleanser FREE imported from Beautysphere.',
    1903.00,
    'buy_uv_doux_silicon_sunscreen_gel_100gm_and_get_a_uv_doux_face_cleanser_free.jpg',
    16
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'SKIN1004 Centella Ampoule 30ml (Clearance)',
    'SKIN1004 Centella Ampoule 30ml (Clearance) imported from Beautysphere.',
    1050.00,
    'skin1004_centella_ampoule_30ml_clearance.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance)',
    'Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance) imported from Beautysphere.',
    1400.00,
    'beauty_of_joseon_glow_serum_propolis_niacinamide_30ml_clearance.jpg',
    7
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Beauty Of Joseon Sun Serum Ginseng - 50ml (Clearance)',
    'Beauty Of Joseon Sun Serum Ginseng - 50ml (Clearance) imported from Beautysphere.',
    1500.00,
    'beauty_of_joseon_sun_serum_ginseng_50ml_clearance.jpg',
    6
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'CeraVe Sunscreen Stick SPF 50  Clearance',
    'CeraVe Sunscreen Stick SPF 50  Clearance imported from Beautysphere.',
    1225.00,
    'cerave_sunscreen_stick_spf_50_clearance.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Buy two Aqualogica Body Mist and Get One for Free (Cherry Blossom Bloom + Ocean Breeze = Sun Kissed Vanilla )',
    'Buy two Aqualogica Body Mist and Get One for Free (Cherry Blossom Bloom + Ocean Breeze = Sun Kissed Vanilla ) imported from Beautysphere.',
    1598.00,
    'buy_two_aqualogica_body_mist_and_get_one_for_free_cherry_blossom_bloom_ocean_bre.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Re\'equil Oil Control & Anti Acne Face Wash 200 ml (Clearance)',
    'Re\'equil Oil Control & Anti Acne Face Wash 200 ml (Clearance) imported from Beautysphere.',
    469.00,
    're_equil_oil_control_anti_acne_face_wash_200_ml_clearance.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Buy two Aqualogica Body Mist and Get One for Free (Cherry Blossom Bloom + Mid Night Bloom = Sun Kissed Vanilla )',
    'Buy two Aqualogica Body Mist and Get One for Free (Cherry Blossom Bloom + Mid Night Bloom = Sun Kissed Vanilla ) imported from Beautysphere.',
    1598.00,
    'buy_two_aqualogica_body_mist_and_get_one_for_free_cherry_blossom_bloom_mid_night.jpg',
    3
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Re\'equil Pitstop Blue Niacinamide Serum 25ml (Clearance)',
    'Re\'equil Pitstop Blue Niacinamide Serum 25ml (Clearance) imported from Beautysphere.',
    839.00,
    're_equil_pitstop_blue_niacinamide_serum_25ml_clearance.jpg',
    13
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Re\'equil Pore Refining 5% Niacinamide Serum 25ml (Clearance)',
    'Re\'equil Pore Refining 5% Niacinamide Serum 25ml (Clearance) imported from Beautysphere.',
    627.00,
    're_equil_pore_refining_5_niacinamide_serum_25ml_clearance.jpg',
    6
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Buy Plum BodyLovin\' Oh So Pistachio Perfume 50ml  and Get Plum body lovin\' vanilla caramello body lotion 90 ml For free',
    'Buy Plum BodyLovin\' Oh So Pistachio Perfume 50ml  and Get Plum body lovin\' vanilla caramello body lotion 90 ml For free imported from Beautysphere.',
    1223.00,
    'buy_plum_bodylovin_oh_so_pistachio_perfume_50ml_and_get_plum_body_lovin_vanilla_.jpg',
    3
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Re\'equil Radiance Boosting Face Toner Vitamin C Face Toner',
    'Re\'equil Radiance Boosting Face Toner Vitamin C Face Toner imported from Beautysphere.',
    697.00,
    're_equil_radiance_boosting_face_toner_vitamin_c_face_toner.jpg',
    5
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Buy Plum BodyLovin\' Vanilla Vibes Eau De Parfum 50ml and get Plum body lovin\' vanilla caramello body lotion 90 ml For Free',
    'Buy Plum BodyLovin\' Vanilla Vibes Eau De Parfum 50ml and get Plum body lovin\' vanilla caramello body lotion 90 ml For Free imported from Beautysphere.',
    1087.00,
    'buy_plum_bodylovin_vanilla_vibes_eau_de_parfum_50ml_and_get_plum_body_lovin_vani.jpg',
    10
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Re\'equil Skin Clarifying Serum (1% BHA Peptide Serum)(Clearance)',
    'Re\'equil Skin Clarifying Serum (1% BHA Peptide Serum)(Clearance) imported from Beautysphere.',
    697.00,
    're_equil_skin_clarifying_serum_1_bha_peptide_serum_clearance.jpg',
    15
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Minimalist Light Fluid Sunscreen SPF 50 PA++++ 50ml',
    'Minimalist Light Fluid Sunscreen SPF 50 PA++++ 50ml imported from Beautysphere.',
    759.00,
    'minimalist_light_fluid_sunscreen_spf_50_pa_50ml.jpg',
    20
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Buy Combo Of UV Doux Silicone Sunscreen Gel - 50gm and Acmist Moisturizing Cream Gel - 100 gm and get Uv Doux Face Cleanser 125ml for free',
    'Buy Combo Of UV Doux Silicone Sunscreen Gel - 50gm and Acmist Moisturizing Cream Gel - 100 gm and get Uv Doux Face Cleanser 125ml for free imported from Beautysphere.',
    2479.00,
    'buy_combo_of_uv_doux_silicone_sunscreen_gel_50gm_and_acmist_moisturizing_cream_g.jpg',
    3
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    5,
    'Plum BodyLovin Vanilla Caramello Body Lotion With Cocoa Butter - 400ml',
    'Plum BodyLovin Vanilla Caramello Body Lotion With Cocoa Butter - 400ml imported from Beautysphere.',
    608.00,
    'plum_bodylovin_vanilla_caramello_body_lotion_with_cocoa_butter_400ml.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Derma Co. Ceramide + HA Intense Moisturizer - 50gm',
    'Derma Co. Ceramide + HA Intense Moisturizer - 50gm imported from Beautysphere.',
    515.00,
    'derma_co_ceramide_ha_intense_moisturizer_50gm.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Dr.sheth\'s Kesar & Kojic Acid Underarm Roll On - 50ml',
    'Dr.sheth\'s Kesar & Kojic Acid Underarm Roll On - 50ml imported from Beautysphere.',
    575.00,
    'dr_sheth_s_kesar_kojic_acid_underarm_roll_on_50ml.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Bare Anatomy Ultra-Smoothing Shampoo & Hair Mask Travel Pack | Improves Hair Smoothness | Deep Conditioning & Frizz Control for All Hair Types | Suitable for Men & Women | 40ml each',
    'Bare Anatomy Ultra-Smoothing Shampoo & Hair Mask Travel Pack | Improves Hair Smoothness | Deep Conditioning & Frizz Control for All Hair Types | Suitable for Men & Women | 40ml each imported from Beautysphere.',
    367.00,
    'bare_anatomy_ultra_smoothing_shampoo_hair_mask_travel_pack_improves_hair_smoothn.jpg',
    10
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    5,
    'Buy1 Get 1 Free Plum body lovin\' vanilla caramello body lotion 90 ml',
    'Buy1 Get 1 Free Plum body lovin\' vanilla caramello body lotion 90 ml imported from Beautysphere.',
    302.00,
    'buy1_get_1_free_plum_body_lovin_vanilla_caramello_body_lotion_90_ml.jpg',
    154
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'Bare Anatomy Anti-Dandruff Shampoo & Conditioner Travel kit | Up to 100% Dandruff Control Reduces Dryness & Frizz | For All Hair Types | 100ml + 100gm',
    'Bare Anatomy Anti-Dandruff Shampoo & Conditioner Travel kit | Up to 100% Dandruff Control Reduces Dryness & Frizz | For All Hair Types | 100ml + 100gm imported from Beautysphere.',
    795.00,
    'bare_anatomy_anti_dandruff_shampoo_conditioner_travel_kit_up_to_100_dandruff_con.jpg',
    6
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Mamaearth Rice Water Dewy Face Toner With Rice Water & 4% Niacinamide (150ml)',
    'Mamaearth Rice Water Dewy Face Toner With Rice Water & 4% Niacinamide (150ml) imported from Beautysphere.',
    618.00,
    'mamaearth_rice_water_dewy_face_toner_with_rice_water_4_niacinamide_150ml.jpg',
    121
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'Bare Anatomy Anti-Hair Fall Shampoo & Conditioner Travel Kit | Provides 5X Hair Fall Control | Adenosine, Redensyl, Rosemary & Peptides | Reduces Hair Fall | For All Hair Types | 100ml + 100g',
    'Bare Anatomy Anti-Hair Fall Shampoo & Conditioner Travel Kit | Provides 5X Hair Fall Control | Adenosine, Redensyl, Rosemary & Peptides | Reduces Hair Fall | For All Hair Types | 100ml + 100g imported from Beautysphere.',
    795.00,
    'bare_anatomy_anti_hair_fall_shampoo_conditioner_travel_kit_provides_5x_hair_fall.jpg',
    6
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    5,
    'Vaseline Gluta-Hya Dewy Radiance Lotion for Face & Body',
    'Vaseline Gluta-Hya Dewy Radiance Lotion for Face & Body imported from Beautysphere.',
    428.00,
    'vaseline_gluta_hya_dewy_radiance_lotion_for_face_body.jpg',
    35
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Minimalist Spf 30 Body Lotion 150gm',
    'Minimalist Spf 30 Body Lotion 150gm imported from Beautysphere.',
    759.00,
    'minimalist_spf_30_body_lotion_150gm.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'JM solution Honey Luminous Royal Propolis Mask (Per sheet) Oct-25',
    'JM solution Honey Luminous Royal Propolis Mask (Per sheet) Oct-25 imported from Beautysphere.',
    150.00,
    'jm_solution_honey_luminous_royal_propolis_mask_per_sheet_oct_25.jpg',
    12
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'JM solution Water Luminous Nmn Mask Premium 5 Sheet per sheet Sep-26',
    'JM solution Water Luminous Nmn Mask Premium 5 Sheet per sheet Sep-26 imported from Beautysphere.',
    150.00,
    'jm_solution_water_luminous_nmn_mask_premium_5_sheet_per_sheet_sep_26.jpg',
    16
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'JM solution Water Luminous S.O.S Ringer Mask Premium 1 sheet Aug-26',
    'JM solution Water Luminous S.O.S Ringer Mask Premium 1 sheet Aug-26 imported from Beautysphere.',
    150.00,
    'jm_solution_water_luminous_s_o_s_ringer_mask_premium_1_sheet_aug_26.jpg',
    17
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Bare Anatomy Ultra Smoothing Hair Serum -50ml (Bb) (01/25)',
    'Bare Anatomy Ultra Smoothing Hair Serum -50ml (Bb) (01/25) imported from Beautysphere.',
    608.00,
    'bare_anatomy_ultra_smoothing_hair_serum_50ml_bb_01_25.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    6,
    'DUCARE CLASSIC GREEN 13 in1 Makeup Brushes Set',
    'DUCARE CLASSIC GREEN 13 in1 Makeup Brushes Set imported from Beautysphere.',
    3200.00,
    'ducare_classic_green_13_in1_makeup_brushes_set.jpg',
    8
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Melano CC Vitamin C Facial Mask (Single Sheet) - For Radiant and Glowing Skin',
    'Melano CC Vitamin C Facial Mask (Single Sheet) - For Radiant and Glowing Skin imported from Beautysphere.',
    196.00,
    'melano_cc_vitamin_c_facial_mask_single_sheet_for_radiant_and_glowing_skin.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    2,
    'Buy 3 Get 1 free Star Struck Mini BFF Lipstick | 1.6gms	(Blush Mauve, Bare, Pink Lady, Glam)',
    'Buy 3 Get 1 free Star Struck Mini BFF Lipstick | 1.6gms	(Blush Mauve, Bare, Pink Lady, Glam) imported from Beautysphere.',
    1170.00,
    'buy_3_get_1_free_star_struck_mini_bff_lipstick_1_6gms_blush_mauve_bare_pink_lady.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Anua Heartleaf 77 Soothing Toner - 250ml',
    'Anua Heartleaf 77 Soothing Toner - 250ml imported from Beautysphere.',
    1500.00,
    'anua_heartleaf_77_soothing_toner_250ml.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'I\'m From Rice Toner 150ml',
    'I\'m From Rice Toner 150ml imported from Beautysphere.',
    2925.00,
    'i_m_from_rice_toner_150ml.jpg',
    5
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'The Ordinary Hyaluronic Acid 2% + B5 Face Serum 30ml',
    'The Ordinary Hyaluronic Acid 2% + B5 Face Serum 30ml imported from Beautysphere.',
    1870.00,
    'the_ordinary_hyaluronic_acid_2_b5_face_serum_30ml.jpg',
    20
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Buy 2 The Derma Co. 1% Hyaluronic Sunscreen Aqua Gel - 80gm and get Derma Co 10% Niacinamide Serum - 10ml For FREEE',
    'Buy 2 The Derma Co. 1% Hyaluronic Sunscreen Aqua Gel - 80gm and get Derma Co 10% Niacinamide Serum - 10ml For FREEE imported from Beautysphere.',
    1933.00,
    'buy_2_the_derma_co_1_hyaluronic_sunscreen_aqua_gel_80gm_and_get_derma_co_10_niac.jpg',
    1
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    2,
    'Essence I Love Extreme Crazy Volume Mascara 12ml (2.1)',
    'Essence I Love Extreme Crazy Volume Mascara 12ml (2.1) imported from Beautysphere.',
    882.00,
    'essence_i_love_extreme_crazy_volume_mascara_12ml_2_1.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'SKIN DEVA 20% VITAMIN C+ E + FERULIC ACID SERUM 30ml (2.1)',
    'SKIN DEVA 20% VITAMIN C+ E + FERULIC ACID SERUM 30ml (2.1) imported from Beautysphere.',
    2850.00,
    'skin_deva_20_vitamin_c_e_ferulic_acid_serum_30ml_2_1.jpg',
    5
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    2,
    'Essence | I Love Extreme Volume Mascara Waterproof 12ml (2.1)',
    'Essence | I Love Extreme Volume Mascara Waterproof 12ml (2.1) imported from Beautysphere.',
    960.00,
    'essence_i_love_extreme_volume_mascara_waterproof_12ml_2_1.jpg',
    15
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'Batiste Dry Shampoo Tropical - 200ml',
    'Batiste Dry Shampoo Tropical - 200ml imported from Beautysphere.',
    499.00,
    'batiste_dry_shampoo_tropical_200ml.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'ARM & HAMMER Deodorant Ultramax Unscented, 73gm',
    'ARM & HAMMER Deodorant Ultramax Unscented, 73gm imported from Beautysphere.',
    602.00,
    'arm_hammer_deodorant_ultramax_unscented_73gm.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'FURR By Pee Safe Acne Relief Patches (30 patches)',
    'FURR By Pee Safe Acne Relief Patches (30 patches) imported from Beautysphere.',
    268.00,
    'furr_by_pee_safe_acne_relief_patches_30_patches.jpg',
    10
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'FURR Scalp Massager | Shampoo & Conditioner Massager | Exfoliating with scalp care | Soft Silicone Bristles | Reduces Dandruff | Improves Blood Circulation | 1 N',
    'FURR Scalp Massager | Shampoo & Conditioner Massager | Exfoliating with scalp care | Soft Silicone Bristles | Reduces Dandruff | Improves Blood Circulation | 1 N imported from Beautysphere.',
    223.00,
    'furr_scalp_massager_shampoo_conditioner_massager_exfoliating_with_scalp_care_sof.jpg',
    11
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    2,
    'Batiste Dry Shampoo 200ml - Blush',
    'Batiste Dry Shampoo 200ml - Blush imported from Beautysphere.',
    499.00,
    'batiste_dry_shampoo_200ml_blush.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'ARM & HAMMER Ultramax Cool Blast Antiperspirant And Deodorant ,73gm',
    'ARM & HAMMER Ultramax Cool Blast Antiperspirant And Deodorant ,73gm imported from Beautysphere.',
    602.00,
    'arm_hammer_ultramax_cool_blast_antiperspirant_and_deodorant_73gm.jpg',
    8
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    2,
    'ARM & HAMMER Ultra Max Powder Fresh Antiperspirant Deodorant - 73gm',
    'ARM & HAMMER Ultra Max Powder Fresh Antiperspirant Deodorant - 73gm imported from Beautysphere.',
    602.00,
    'arm_hammer_ultra_max_powder_fresh_antiperspirant_deodorant_73gm.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Chemist At Play Acne Control Serum 2% Salicylic Acid Serum with Lactic Acid for Face - 30 ml (Bb) (02/25)',
    'Chemist At Play Acne Control Serum 2% Salicylic Acid Serum with Lactic Acid for Face - 30 ml (Bb) (02/25) imported from Beautysphere.',
    767.00,
    'chemist_at_play_acne_control_serum_2_salicylic_acid_serum_with_lactic_acid_for_f.jpg',
    2
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Plum E-Luminence Simply Supple Cleansing Balm - 90gm + Plum E-luminence Deep Moisturizing Creme, 50ml',
    'Plum E-Luminence Simply Supple Cleansing Balm - 90gm + Plum E-luminence Deep Moisturizing Creme, 50ml imported from Beautysphere.',
    1597.00,
    'plum_e_luminence_simply_supple_cleansing_balm_90gm_plum_e_luminence_deep_moistur.jpg',
    6
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Chemist At Play 5% AHAs Under Arm Roll On - Aqua Fragrance - 40ML',
    'Chemist At Play 5% AHAs Under Arm Roll On - Aqua Fragrance - 40ML imported from Beautysphere.',
    574.00,
    'chemist_at_play_5_ahas_under_arm_roll_on_aqua_fragrance_40ml.jpg',
    11
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Aqualogica Refresh+ Cherry Blossom Bloom Perfume Body Mist with Zemea and Hyaluronic Acid 150 ml',
    'Aqualogica Refresh+ Cherry Blossom Bloom Perfume Body Mist with Zemea and Hyaluronic Acid 150 ml imported from Beautysphere.',
    719.00,
    'aqualogica_refresh_cherry_blossom_bloom_perfume_body_mist_with_zemea_and_hyaluro.jpg',
    36
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Minimalist 2% Salicylic Acid Serum - 30ml',
    'Minimalist 2% Salicylic Acid Serum - 30ml imported from Beautysphere.',
    837.00,
    'minimalist_2_salicylic_acid_serum_30ml.jpg',
    1
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Aqualogica Refresh + On The Go perfume Body Mist Set of 3',
    'Aqualogica Refresh + On The Go perfume Body Mist Set of 3 imported from Beautysphere.',
    862.00,
    'aqualogica_refresh_on_the_go_perfume_body_mist_set_of_3.jpg',
    56
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Plum BodyLovin\' Vanilla Vibes Body Mist',
    'Plum BodyLovin\' Vanilla Vibes Body Mist imported from Beautysphere.',
    556.00,
    'plum_bodylovin_vanilla_vibes_body_mist.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Bare Anatomy Advanced Hair Growth Serum - 30ml',
    'Bare Anatomy Advanced Hair Growth Serum - 30ml imported from Beautysphere.',
    1223.00,
    'bare_anatomy_advanced_hair_growth_serum_30ml.jpg',
    14
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'Moonwake Rosemary Hair Oil with Rosemary For Long, Luscious, Strong & Shiny Hair',
    'Moonwake Rosemary Hair Oil with Rosemary For Long, Luscious, Strong & Shiny Hair imported from Beautysphere.',
    750.00,
    'moonwake_rosemary_hair_oil_with_rosemary_for_long_luscious_strong_shiny_hair.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Derma Co. 2% Salicylic Acid Serum - 30ml',
    'Derma Co. 2% Salicylic Acid Serum - 30ml imported from Beautysphere.',
    735.00,
    'derma_co_2_salicylic_acid_serum_30ml.jpg',
    21
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Aqualogica Radiance+ Dewy Gel Sunscreen - 50g | SPF 50+ PA++++| New-age Filters | Anti Pollution Factor| Lightweight | For Men & Women',
    'Aqualogica Radiance+ Dewy Gel Sunscreen - 50g | SPF 50+ PA++++| New-age Filters | Anti Pollution Factor| Lightweight | For Men & Women imported from Beautysphere.',
    647.00,
    'aqualogica_radiance_dewy_gel_sunscreen_50g_spf_50_pa_new_age_filters_anti_pollut.jpg',
    18
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Mamaearth Oil-Free Face Moisturizer for Acne-Prone Skin - 80ml',
    'Mamaearth Oil-Free Face Moisturizer for Acne-Prone Skin - 80ml imported from Beautysphere.',
    469.00,
    'mamaearth_oil_free_face_moisturizer_for_acne_prone_skin_80ml.jpg',
    13
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Plum Mandarin & Vitamin C Serum',
    'Plum Mandarin & Vitamin C Serum imported from Beautysphere.',
    1113.00,
    'plum_mandarin_vitamin_c_serum.jpg',
    8
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Aqualogica Glow+ Dewy Sunscreen - 50gm',
    'Aqualogica Glow+ Dewy Sunscreen - 50gm imported from Beautysphere.',
    646.00,
    'aqualogica_glow_dewy_sunscreen_50gm.jpg',
    13
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Derma Co 10% Vitamin C Face Serum',
    'Derma Co 10% Vitamin C Face Serum imported from Beautysphere.',
    514.00,
    'derma_co_10_vitamin_c_face_serum.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'The Derma Co. 1% Hyaluronic Quick-Absorbing Sunscreen Spray SPF 50 PA+++ - 100ml',
    'The Derma Co. 1% Hyaluronic Quick-Absorbing Sunscreen Spray SPF 50 PA+++ - 100ml imported from Beautysphere.',
    1029.00,
    'the_derma_co_1_hyaluronic_quick_absorbing_sunscreen_spray_spf_50_pa_100ml.jpg',
    17
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Minimalist 2% Salicylic Acid + LHA cleanser - 100ml',
    'Minimalist 2% Salicylic Acid + LHA cleanser - 100ml imported from Beautysphere.',
    457.00,
    'minimalist_2_salicylic_acid_lha_cleanser_100ml.jpg',
    15
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Plum 3% Niacinamide & Rice Water SPF 50 Sheer-Tinted Sunscreen',
    'Plum 3% Niacinamide & Rice Water SPF 50 Sheer-Tinted Sunscreen imported from Beautysphere.',
    702.00,
    'plum_3_niacinamide_rice_water_spf_50_sheer_tinted_sunscreen.jpg',
    9
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    6,
    'Combo Of COSRX Advance Snail 96 Mucin Power Essence and Advance Snail 92 All in One',
    'Combo Of COSRX Advance Snail 96 Mucin Power Essence and Advance Snail 92 All in One imported from Beautysphere.',
    4720.00,
    'combo_of_cosrx_advance_snail_96_mucin_power_essence_and_advance_snail_92_all_in_.jpg',
    4
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Derma Co 1% Salicylic Acid Gel Face Wash with Salicylic Acid & Witch Hazel',
    'Derma Co 1% Salicylic Acid Gel Face Wash with Salicylic Acid & Witch Hazel imported from Beautysphere.',
    442.00,
    'derma_co_1_salicylic_acid_gel_face_wash_with_salicylic_acid_witch_hazel.jpg',
    21
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Acmist Moisturizing Cream Gel',
    'Acmist Moisturizing Cream Gel imported from Beautysphere.',
    1073.00,
    'acmist_moisturizing_cream_gel.jpg',
    18
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Mamaearth Rice Face Wash - 100ml',
    'Mamaearth Rice Face Wash - 100ml imported from Beautysphere.',
    397.00,
    'mamaearth_rice_face_wash_100ml.jpg',
    52
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    4,
    'Chemist at Play Exfoliating Body Wash with Ceramides | For Rough & Bumpy Skin | 236 ml',
    'Chemist at Play Exfoliating Body Wash with Ceramides | For Rough & Bumpy Skin | 236 ml imported from Beautysphere.',
    575.00,
    'chemist_at_play_exfoliating_body_wash_with_ceramides_for_rough_bumpy_skin_236_ml.jpg',
    20
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'UV Doux SPF 50 Tinted Mineral Sunscreen Gel | 100% Physical Reef-Safe Protection with Zinc Oxide & Titanium Dioxide | Matte Finish, No White Cast | Safe for Kids | All Skin Types 50g',
    'UV Doux SPF 50 Tinted Mineral Sunscreen Gel | 100% Physical Reef-Safe Protection with Zinc Oxide & Titanium Dioxide | Matte Finish, No White Cast | Safe for Kids | All Skin Types 50g imported from Beautysphere.',
    1366.00,
    'uv_doux_spf_50_tinted_mineral_sunscreen_gel_100_physical_reef_safe_protection_wi.jpg',
    50
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    3,
    'Bare Anatomy Anti Dandruff Shampoo - 250ml',
    'Bare Anatomy Anti Dandruff Shampoo - 250ml imported from Beautysphere.',
    785.00,
    'bare_anatomy_anti_dandruff_shampoo_250ml.jpg',
    15
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'UV Doux SPF 50 PA+++ Lightweight Sunscreen Gel – No White Cast, Water Resistant & Non-Comedogenic | Broad Spectrum Protection for Face & Body',
    'UV Doux SPF 50 PA+++ Lightweight Sunscreen Gel – No White Cast, Water Resistant & Non-Comedogenic | Broad Spectrum Protection for Face & Body imported from Beautysphere.',
    2015.00,
    'uv_doux_spf_50_pa_lightweight_sunscreen_gel_no_white_cast_water_resistant_non_co.jpg',
    13
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Dot & Key Strawberry Dew Tinted Sunscreen SPF 50+ Pa++++ - 02 Warm Ivory',
    'Dot & Key Strawberry Dew Tinted Sunscreen SPF 50+ Pa++++ - 02 Warm Ivory imported from Beautysphere.',
    790.00,
    'dot_key_strawberry_dew_tinted_sunscreen_spf_50_pa_02_warm_ivory.jpg',
    0
);


INSERT INTO products
(category_id, name, description, price, image, stock)
VALUES
(
    1,
    'Minimalist 10% Vitamin B5 Gel Face Moisturizer - 50gm',
    'Minimalist 10% Vitamin B5 Gel Face Moisturizer - 50gm imported from Beautysphere.',
    533.00,
    'minimalist_10_vitamin_b5_gel_face_moisturizer_50gm.jpg',
    22
);


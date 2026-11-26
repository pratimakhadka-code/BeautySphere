-- Cart items and order history for demo customers
USE beautysphere;

INSERT INTO cart_items (user_id, product_id, quantity)
SELECT u.id, p.id, 2 FROM users u, products p
WHERE u.email = 'akraj.bhattarai@gmail.com' AND p.name = 'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN)'
ON DUPLICATE KEY UPDATE quantity = 2;

INSERT INTO cart_items (user_id, product_id, quantity)
SELECT u.id, p.id, 1 FROM users u, products p
WHERE u.email = 'akraj.bhattarai@gmail.com' AND p.name = 'Minimalist 10% Vitamin B5 Gel Face Moisturizer - 50gm'
ON DUPLICATE KEY UPDATE quantity = 1;

INSERT INTO cart_items (user_id, product_id, quantity)
SELECT u.id, p.id, 1 FROM users u, products p
WHERE u.email = 'sunita.rimal@gmail.com' AND p.name = 'Pilgrim 3% Redensyl & 4% Anagain Advanced Hair Growth Serum - 50ml'
ON DUPLICATE KEY UPDATE quantity = 1;

INSERT INTO cart_items (user_id, product_id, quantity)
SELECT u.id, p.id, 1 FROM users u, products p
WHERE u.email = 'pramisha.khanal@gmail.com' AND p.name = 'Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance)'
ON DUPLICATE KEY UPDATE quantity = 1;

INSERT INTO cart_items (user_id, product_id, quantity)
SELECT u.id, p.id, 2 FROM users u, products p
WHERE u.email = 'pramisha.khanal@gmail.com' AND p.name = 'Bare Anatomy Anti Dandruff Shampoo - 250ml'
ON DUPLICATE KEY UPDATE quantity = 2;

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250529AK001', 0, 'delivered', 'paid', 'ESW0001AK',
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 14 DAY)
FROM users u WHERE u.email = 'akraj.bhattarai@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'LAKME Sun Expert SPF 50 PA+++ Ultra Matte Lotion - 50ml (IN)'
WHERE o.order_number = 'BS250529AK001' AND u.email = 'akraj.bhattarai@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Minimalist Light Fluid Sunscreen SPF 50 PA++++ 50ml'
WHERE o.order_number = 'BS250529AK001' AND u.email = 'akraj.bhattarai@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250529AK001';

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250520SR002', 0, 'shipped', 'paid', 'ESW0002SR',
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 9 DAY)
FROM users u WHERE u.email = 'sunita.rimal@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Buy Plum BodyLovin\' Vanilla Caramello Eau De Parfum 50ml  and get Plum body lovin\' vanilla caramello body lotion 90 ml For free'
WHERE o.order_number = 'BS250520SR002' AND u.email = 'sunita.rimal@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250520SR002';

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250515PK003', 0, 'processing', 'paid', 'ESW0003PK',
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 14 DAY)
FROM users u WHERE u.email = 'pramisha.khanal@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 2, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Beauty Of Joseon Glow Serum Propolis+ Niacinamide - 30ml (Clearance)'
WHERE o.order_number = 'BS250515PK003' AND u.email = 'pramisha.khanal@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250515PK003';

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250528ST004', 0, 'pending', 'unpaid', NULL,
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 1 DAY)
FROM users u WHERE u.email = 'shila.thapa@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Mamaearth Rice Water Combo'
WHERE o.order_number = 'BS250528ST004' AND u.email = 'shila.thapa@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250528ST004';

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250510AS005', 0, 'delivered', 'paid', 'ESW0005AS',
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 19 DAY)
FROM users u WHERE u.email = 'abhinav.sapkota@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Bare Anatomy Anti Dandruff Shampoo - 250ml'
WHERE o.order_number = 'BS250510AS005' AND u.email = 'abhinav.sapkota@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'UV Doux SPF 50 PA+++ Lightweight Sunscreen Gel – No White Cast, Water Resistant & Non-Comedogenic | Broad Spectrum Protection for Face & Body'
WHERE o.order_number = 'BS250510AS005' AND u.email = 'abhinav.sapkota@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250510AS005';

INSERT INTO orders (user_id, order_number, total_amount, status, payment_status, esewa_ref, shipping_name, shipping_phone, shipping_address, created_at)
SELECT u.id, 'BS250525AS006', 0, 'cancelled', 'failed', NULL,
CONCAT(u.first_name, ' ', u.last_name), u.phone, u.address,
DATE_SUB(NOW(), INTERVAL 4 DAY)
FROM users u WHERE u.email = 'abhinav.sapkota@gmail.com';

INSERT INTO order_items (order_id, product_id, product_name, quantity, price)
SELECT o.id, p.id, p.name, 1, p.price
FROM orders o
JOIN users u ON u.id = o.user_id
JOIN products p ON p.name = 'Dot & Key Strawberry Dew Tinted Sunscreen SPF 50+ Pa++++ - 02 Warm Ivory'
WHERE o.order_number = 'BS250525AS006' AND u.email = 'abhinav.sapkota@gmail.com';

UPDATE orders o SET total_amount = (
  SELECT COALESCE(SUM(oi.price * oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id
) WHERE o.order_number = 'BS250525AS006';

USE online_hair_salon_inventory_system;

SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO users (username, email, password_hash, role)
SELECT sample.username, sample.email, sample.password_hash, sample.role
FROM (
    SELECT 'Salon Admin' AS username,
           'admin@salon.example' AS email,
           '$2y$10$goIEgdNbGNgSiKpyAyPKEetDMLUfstzw/h6Qhi2EZDrNE62Z3l.Gu' AS password_hash,
           'admin' AS role
    UNION ALL
    SELECT 'Salon Staff', 'staff@salon.example',
           '$2y$10$goIEgdNbGNgSiKpyAyPKEetDMLUfstzw/h6Qhi2EZDrNE62Z3l.Gu',
           'staff'
) AS sample
WHERE NOT EXISTS (
    SELECT 1 FROM users existing WHERE existing.email = sample.email
);

INSERT INTO categories (name, description)
SELECT sample.name, sample.description
FROM (
    SELECT 'Hair Care' AS name, 'Shampoo, conditioner and hair masks' AS description
    UNION ALL
    SELECT 'Styling', 'Gels, serums and finishing products'
    UNION ALL
    SELECT 'Color', 'Hair colour cream and developers'
    UNION ALL
    SELECT 'Treatments', 'Keratin and repair treatments'
) AS sample
WHERE NOT EXISTS (
    SELECT 1 FROM categories existing WHERE existing.name = sample.name
);

INSERT INTO suppliers (name, phone, email)
SELECT sample.name, sample.phone, sample.email
FROM (
    SELECT 'Beauty World Supplies' AS name,
           '+250788000111' AS phone,
           'orders@beautyworld.example' AS email
    UNION ALL
    SELECT 'Kigali Hair Products', '+250788000222', 'sales@kigalihair.example'
    UNION ALL
    SELECT 'Rwanda Beauty Store', '+250788000333', 'info@rwandabeauty.example'
) AS sample
WHERE NOT EXISTS (
    SELECT 1 FROM suppliers existing WHERE existing.email = sample.email
);

INSERT INTO products
    (name, brand, category_id, stock, reorder_level, price)
SELECT sample.name, sample.brand, category.category_id,
       sample.stock, sample.reorder_level, sample.price
FROM (
    SELECT 'Moisture Shampoo' AS name, 'Wella Professionals' AS brand,
           'Hair Care' AS category_name, 24 AS stock, 8 AS reorder_level,
           18000.00 AS price
    UNION ALL
    SELECT 'Daily Conditioner', 'Wella Professionals', 'Hair Care',
           18, 8, 16000.00
    UNION ALL
    SELECT 'Repair Hair Mask', 'Schwarzkopf Professional', 'Hair Care',
           12, 5, 22000.00
    UNION ALL
    SELECT 'Argan Oil Serum', 'Moroccanoil', 'Styling',
           8, 5, 25000.00
    UNION ALL
    SELECT 'Permanent Hair Color Cream', 'L''Oreal Professionnel', 'Color',
           20, 6, 12000.00
    UNION ALL
    SELECT 'Developer 6%', 'L''Oreal Professionnel', 'Color',
           15, 5, 8000.00
    UNION ALL
    SELECT 'Professional Styling Gel', 'Schwarzkopf Professional', 'Styling',
           4, 5, 9000.00
    UNION ALL
    SELECT 'Keratin Smoothing Treatment', 'Salon Essentials', 'Treatments',
           3, 4, 45000.00
) AS sample
JOIN categories category ON category.name = sample.category_name
WHERE NOT EXISTS (
    SELECT 1 FROM products existing
    WHERE existing.name = sample.name AND existing.brand = sample.brand
);

INSERT INTO stock_movements
    (product_id, type, quantity, movement_date, supplier_id)
SELECT product.product_id, sample.type, sample.quantity,
       sample.movement_date, supplier.supplier_id
FROM (
    SELECT 'Moisture Shampoo' AS product_name,
           'Wella Professionals' AS brand,
           'in' AS type, 30 AS quantity,
           '2026-11-01 09:00:00' AS movement_date,
           'orders@beautyworld.example' AS supplier_email
    UNION ALL
    SELECT 'Moisture Shampoo', 'Wella Professionals', 'out', 6,
           '2026-11-20 10:00:00', NULL
    UNION ALL
    SELECT 'Daily Conditioner', 'Wella Professionals', 'in', 25,
           '2026-11-02 09:00:00', 'orders@beautyworld.example'
    UNION ALL
    SELECT 'Daily Conditioner', 'Wella Professionals', 'out', 7,
           '2026-11-21 10:00:00', NULL
    UNION ALL
    SELECT 'Repair Hair Mask', 'Schwarzkopf Professional', 'in', 15,
           '2026-11-03 09:00:00', 'sales@kigalihair.example'
    UNION ALL
    SELECT 'Repair Hair Mask', 'Schwarzkopf Professional', 'out', 3,
           '2026-11-21 11:00:00', NULL
    UNION ALL
    SELECT 'Argan Oil Serum', 'Moroccanoil', 'in', 12,
           '2026-11-04 09:00:00', 'info@rwandabeauty.example'
    UNION ALL
    SELECT 'Argan Oil Serum', 'Moroccanoil', 'out', 4,
           '2026-11-22 10:00:00', NULL
    UNION ALL
    SELECT 'Permanent Hair Color Cream', 'L''Oreal Professionnel', 'in', 24,
           '2026-11-05 09:00:00', 'sales@kigalihair.example'
    UNION ALL
    SELECT 'Permanent Hair Color Cream', 'L''Oreal Professionnel', 'out', 4,
           '2026-11-22 11:00:00', NULL
    UNION ALL
    SELECT 'Developer 6%', 'L''Oreal Professionnel', 'in', 20,
           '2026-11-06 09:00:00', 'sales@kigalihair.example'
    UNION ALL
    SELECT 'Developer 6%', 'L''Oreal Professionnel', 'out', 5,
           '2026-11-23 10:00:00', NULL
    UNION ALL
    SELECT 'Professional Styling Gel', 'Schwarzkopf Professional', 'in', 12,
           '2026-11-07 09:00:00', 'info@rwandabeauty.example'
    UNION ALL
    SELECT 'Professional Styling Gel', 'Schwarzkopf Professional', 'out', 8,
           '2026-11-24 10:00:00', NULL
    UNION ALL
    SELECT 'Keratin Smoothing Treatment', 'Salon Essentials', 'in', 8,
           '2026-11-08 09:00:00', 'orders@beautyworld.example'
    UNION ALL
    SELECT 'Keratin Smoothing Treatment', 'Salon Essentials', 'out', 5,
           '2026-11-24 11:00:00', NULL
) AS sample
JOIN products product
    ON product.name = sample.product_name
   AND product.brand = sample.brand
LEFT JOIN suppliers supplier
    ON supplier.email = sample.supplier_email
WHERE (sample.supplier_email IS NULL OR supplier.supplier_id IS NOT NULL)
  AND NOT EXISTS (
      SELECT 1 FROM stock_movements movement
      WHERE movement.product_id = product.product_id
        AND movement.type = sample.type
        AND movement.quantity = sample.quantity
        AND movement.movement_date = sample.movement_date
        AND movement.supplier_id <=> supplier.supplier_id
  );

SET FOREIGN_KEY_CHECKS = 1;

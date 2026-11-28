-- Amar Dokan upgrade migration (run once on an existing database)
-- Aligns existing tables with the checkout/admin order code.

ALTER TABLE orders
    ADD COLUMN customer_name VARCHAR(150) NULL AFTER user_id,
    ADD COLUMN notes TEXT NULL,
    ADD COLUMN payment_method VARCHAR(30) NOT NULL DEFAULT 'COD';

UPDATE orders o
LEFT JOIN users u ON u.id = o.user_id
SET o.customer_name = COALESCE(u.name, 'Customer')
WHERE o.customer_name IS NULL OR o.customer_name = '';

ALTER TABLE orders
    MODIFY customer_name VARCHAR(150) NOT NULL;

ALTER TABLE order_items
    ADD COLUMN product_name VARCHAR(200) NOT NULL DEFAULT '' AFTER product_id,
    ADD COLUMN line_total DECIMAL(10,2) NOT NULL DEFAULT 0.00;

UPDATE order_items oi
LEFT JOIN products p ON p.id = oi.product_id
SET oi.product_name = COALESCE(p.name, 'Deleted product'),
    oi.line_total = oi.price * oi.quantity
WHERE oi.product_name = '' OR oi.line_total = 0;

-- Allow product deletion while retaining the purchased product name/price snapshot.
ALTER TABLE order_items
    DROP FOREIGN KEY order_items_ibfk_2;

ALTER TABLE order_items
    MODIFY product_id INT(11) NULL;

ALTER TABLE order_items
    ADD CONSTRAINT order_items_ibfk_2
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE SET NULL;

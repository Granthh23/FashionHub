-- Add image column to products table
ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL AFTER description;

-- Check if column was added
SHOW COLUMNS FROM products;

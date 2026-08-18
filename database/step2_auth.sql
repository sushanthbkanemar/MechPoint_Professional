USE mechpoint;

-- Replace the Step 1 demo admin hash with the correct hash for Admin@123.
UPDATE users
SET password_hash = '$2y$12$49bBzv630jGdA17G49BnouNbbVoMFCxNV4.8hglDZ1iIEOdYBWmfe'
WHERE email = 'admin@mechpoint.local';

-- Demo shop account for testing Step 2.
INSERT INTO users (full_name, email, phone, address, password_hash, role)
SELECT 'MechPoint Service Center', 'shop@mechpoint.local', '9888888888',
       'Main Road, Mangalore', '$2y$12$5YzhuJSg9ODLhubOqvxnzuLFmLKa8YMOrgwN.r9lBjRkw5Z2dB9l2', 'shop'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'shop@mechpoint.local');

INSERT INTO shops (owner_user_id, shop_name, email, phone, address, pincode, description, working_hours)
SELECT id, 'MechPoint Service Center', email, phone, address, '575001',
       'Professional automotive repair and maintenance service center.',
       '24/7'
FROM users
WHERE email = 'shop@mechpoint.local'
AND NOT EXISTS (
    SELECT 1 FROM shops WHERE owner_user_id = users.id
);

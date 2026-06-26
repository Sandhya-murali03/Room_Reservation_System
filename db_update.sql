USE luxury_hotel; 
ALTER TABLE login ADD COLUMN name VARCHAR(100) AFTER id; 
ALTER TABLE login ADD COLUMN role VARCHAR(20) DEFAULT 'user' AFTER password; 
UPDATE login SET role='admin', name='Administrator' WHERE email='admin@hotel.com'; 
ALTER TABLE room_booking ADD COLUMN staff_id INT NULL AFTER room_type;

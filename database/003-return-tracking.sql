ALTER TABLE bookings
    ADD COLUMN return_date DATE NULL,
    ADD COLUMN returned_at DATETIME NULL,
    MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'pending';

UPDATE bookings
SET return_date = DATE(DATE_ADD(booked_at, INTERVAL 1 DAY))
WHERE return_date IS NULL;

ALTER TABLE bookings
    MODIFY COLUMN return_date DATE NOT NULL;

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'hotel_user') THEN
        CREATE ROLE hotel_user LOGIN PASSWORD 'hotelpass';
    END IF;
END
$$;

SELECT 'CREATE DATABASE hotel_booking OWNER hotel_user'
WHERE NOT EXISTS (SELECT 1 FROM pg_database WHERE datname = 'hotel_booking')\gexec

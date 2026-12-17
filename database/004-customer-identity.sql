-- Email is the unique login identifier. Customer names may be shared.
ALTER TABLE users
    DROP INDEX username,
    ADD UNIQUE KEY uq_users_email (email);

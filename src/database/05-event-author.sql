-- Starsze wydarzenia nie mają zapisanego autora.
ALTER TABLE events ADD COLUMN IF NOT EXISTS created_by BIGINT
    REFERENCES users(id) ON DELETE SET NULL;

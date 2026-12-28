CREATE EXTENSION IF NOT EXISTS btree_gist;

CREATE TABLE IF NOT EXISTS rooms (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    capacity INTEGER NOT NULL CHECK (capacity > 0)
);

INSERT INTO rooms (name, capacity) VALUES
    ('Sala konferencyjna', 20),
    ('Biuro SSPK', 8),
    ('Pokój projektowy', 6)
ON CONFLICT (name) DO NOTHING;

CREATE TABLE IF NOT EXISTS reservations (
    id SERIAL PRIMARY KEY,
    room_id INTEGER NOT NULL REFERENCES rooms(id),
    user_id BIGINT REFERENCES users(id) ON DELETE SET NULL,
    starts_at TIMESTAMP NOT NULL,
    ends_at TIMESTAMP NOT NULL,
    purpose VARCHAR(150) NOT NULL,
    people INTEGER NOT NULL CHECK (people > 0),
    notes VARCHAR(500) NOT NULL DEFAULT '',
    CHECK (starts_at < ends_at AND starts_at::date = ends_at::date),
    -- W tej samej sali kolejna rezerwacja może zacząć się w chwili zakończenia poprzedniej.
    EXCLUDE USING gist (room_id WITH =, tsrange(starts_at, ends_at, '[)') WITH &&)
);

CREATE INDEX IF NOT EXISTS reservations_starts_at_idx ON reservations(starts_at);

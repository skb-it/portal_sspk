CREATE TABLE IF NOT EXISTS events (
    id SERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    location VARCHAR(150) NOT NULL DEFAULT '',
    category VARCHAR(150) NOT NULL DEFAULT 'Spotkanie',
    starts_at TIMESTAMP NOT NULL,
    ends_at TIMESTAMP NOT NULL
);

INSERT INTO events (title, location, category, starts_at, ends_at) VALUES
(
    'Posiedzenie Parlamentu Studentów',
    'Sala Senacka',
    'Posiedzenie',
    DATE_TRUNC('day', NOW()) + INTERVAL '1 day 18 hours',
    DATE_TRUNC('day', NOW()) + INTERVAL '1 day 20 hours 30 minutes'
),
(
    'Szkolenie z obsługi portalu dla nowych członków',
    'Biuro SSPK',
    'Szkolenie',
    DATE_TRUNC('day', NOW()) + INTERVAL '3 days 16 hours',
    DATE_TRUNC('day', NOW()) + INTERVAL '3 days 17 hours 30 minutes'
),
(
    'Spotkanie organizacyjne Juwenaliów 2027',
    'Online, Google Meet',
    'Spotkanie',
    DATE_TRUNC('day', NOW()) + INTERVAL '9 days 17 hours',
    DATE_TRUNC('day', NOW()) + INTERVAL '9 days 18 hours 30 minutes'
);
CREATE TABLE IF NOT EXISTS polls (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    chair_id BIGINT NOT NULL REFERENCES users(id),
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL DEFAULT '',
    pin VARCHAR(6) NOT NULL CHECK (pin ~ '^[0-9]{6}$'),
    opened_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    closes_at TIMESTAMPTZ NOT NULL,
    votes_for INTEGER NOT NULL DEFAULT 0 CHECK (votes_for >= 0),
    votes_against INTEGER NOT NULL DEFAULT 0 CHECK (votes_against >= 0),
    votes_abstain INTEGER NOT NULL DEFAULT 0 CHECK (votes_abstain >= 0),
    CHECK (closes_at > opened_at),
    -- W sali może trwać tylko jedno głosowanie, także przy równoczesnym otwarciu.
    EXCLUDE USING gist (tstzrange(opened_at, closes_at, '[)') WITH &&)
);

-- Lista uprawnionych z chwili otwarcia. Wybory są zliczane wyłącznie w polls.
CREATE TABLE IF NOT EXISTS poll_participants (
    poll_id BIGINT NOT NULL REFERENCES polls(id),
    user_id BIGINT NOT NULL REFERENCES users(id),
    joined BOOLEAN NOT NULL DEFAULT FALSE,
    voted BOOLEAN NOT NULL DEFAULT FALSE,
    retry_after TIMESTAMPTZ,
    PRIMARY KEY (poll_id, user_id),
    CHECK (NOT voted OR joined)
);

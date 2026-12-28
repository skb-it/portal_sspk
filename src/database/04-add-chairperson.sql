ALTER TABLE users ADD COLUMN IF NOT EXISTS is_chairperson BOOLEAN NOT NULL DEFAULT FALSE;

-- Konto startowe łączy administrację portalu z funkcją przewodniczącego.
UPDATE users
SET is_chairperson = TRUE, updated_at = CURRENT_TIMESTAMP
WHERE email = 'admin@sspk.pk.edu.pl' AND permission = 'admin' AND NOT is_chairperson;

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name TEXT NOT NULL COLLATE NOCASE,
    -- TODO 1: UNIQUE constraint on (user_id, name)
    UNIQUE (user_id, name),
    -- TODO 2: UNIQUE constraint on (id, user_id)
    --         (it looks redundant, but the composite foreign key below requires it)
    UNIQUE (id, user_id),
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE expenses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    category_id INTEGER NOT NULL,
    description TEXT NOT NULL,
    amount_cents INTEGER NOT NULL CHECK (amount_cents > 0),
    spent_on TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    -- TODO 3: composite foreign key: (category_id, user_id) references categories (id, user_id)
    --         with NO ON DELETE clause (deleting a used category must fail)
    FOREIGN KEY (category_id, user_id) REFERENCES categories (id, user_id)
);

CREATE INDEX idx_expenses_user_date ON expenses (user_id, spent_on);
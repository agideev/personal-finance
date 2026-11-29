-- ============================================================
-- Migration: 1.2.0
-- Adds the `currency` column to `users`
-- and converts `incomes.amount` and `expenses.amount` to INT.
-- ============================================================

-- Add currency column ('none' = user hasn't picked a currency yet)
ALTER TABLE users
    ADD COLUMN currency VARCHAR(10) NOT NULL DEFAULT 'none';

-- Convert incomes.amount from DECIMAL to INT
-- 1) Round existing values
UPDATE incomes SET amount = ROUND(amount);

-- 2) Change column type to INT
ALTER TABLE incomes
    MODIFY COLUMN amount INT NOT NULL DEFAULT 0;

-- Convert expenses.amount from DECIMAL to INT
-- 1) Round existing values
UPDATE expenses SET amount = ROUND(amount);

-- 2) Change column type to INT
ALTER TABLE expenses
    MODIFY COLUMN amount INT NOT NULL DEFAULT 0;

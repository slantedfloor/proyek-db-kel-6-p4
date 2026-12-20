SET search_path TO lab_simple, public;

CREATE TABLE IF NOT EXISTS app_user (
    id_user       SERIAL PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash TEXT         NOT NULL,
    nama          VARCHAR(100) NOT NULL,
    role          VARCHAR(10)  NOT NULL CHECK (role IN ('owner', 'employee')),
    id_employee   INTEGER REFERENCES employee(id_employee) ON DELETE SET NULL
);

INSERT INTO app_user (username, password_hash, nama, role, id_employee)
VALUES ('owner', '$2y$10$COGTOjNYU8IXtLBol/CVY.N3AQ7KgttDDF221wnkxXK.kmuBqasdO', 'Owner', 'owner', NULL)
ON CONFLICT (username) DO NOTHING;

INSERT INTO app_user (username, password_hash, nama, role, id_employee)
VALUES ('karyawan', '$2y$10$LUe74m6wYPXLr3HYkRzLR.aBaNr9iIMHdYlDmvtbKsHt1mphs.Lvi', 'Karyawan', 'employee', (SELECT MIN(id_employee) FROM employee))
ON CONFLICT (username) DO NOTHING;

CREATE OR REPLACE FUNCTION fn_order_selesai_harus_lunas() RETURNS trigger AS $$
BEGIN
    IF NEW.status_order = 'Selesai'
       AND NOT EXISTS (SELECT 1 FROM payment WHERE id_order = NEW.id_order AND status = 'Lunas') THEN
        RAISE EXCEPTION 'Pesanan #% tidak bisa berstatus Selesai sebelum pembayaran Lunas.', NEW.id_order;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_order_selesai_lunas ON orders;
CREATE TRIGGER trg_order_selesai_lunas
BEFORE INSERT OR UPDATE OF status_order ON orders
FOR EACH ROW EXECUTE FUNCTION fn_order_selesai_harus_lunas();

CREATE OR REPLACE FUNCTION fn_payment_jaga_order_selesai() RETURNS trigger AS $$
BEGIN
    IF EXISTS (SELECT 1 FROM orders WHERE id_order = OLD.id_order AND status_order = 'Selesai')
       AND (NEW.status <> 'Lunas' OR NEW.id_order <> OLD.id_order) THEN
        RAISE EXCEPTION 'Pesanan #% berstatus Selesai, pembayarannya harus tetap Lunas.', OLD.id_order;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_payment_jaga_selesai ON payment;
CREATE TRIGGER trg_payment_jaga_selesai
BEFORE UPDATE ON payment
FOR EACH ROW EXECUTE FUNCTION fn_payment_jaga_order_selesai();

SELECT o.id_order, o.status_order, p.status AS status_bayar
FROM orders o
LEFT JOIN payment p ON p.id_order = o.id_order
WHERE o.status_order = 'Selesai' AND COALESCE(p.status, '') <> 'Lunas';

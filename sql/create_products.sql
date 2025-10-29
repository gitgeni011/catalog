-- SQL untuk membuat tabel produk (PostgreSQL)
CREATE TABLE IF NOT EXISTS products (
  id SERIAL PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price NUMERIC(12,2) DEFAULT 0,
  image_url TEXT,
  whatsapp_text TEXT,
  created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT now()
);

-- Contoh insert
INSERT INTO products (name, description, price, image_url, whatsapp_text)
VALUES
('Kaos Polos Putih', 'Kaos katun premium, nyaman dipakai sehari-hari.', 75000, '', 'Saya mau pesan Kaos Polos Putih ukuran L'),
('Hoodie Hitam', 'Hoodie fleece tebal, cocok untuk cuaca dingin.', 150000, '', 'Saya mau pesan Hoodie Hitam ukuran M');

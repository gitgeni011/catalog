-- Create settings table for simple key-value site settings
CREATE TABLE IF NOT EXISTS settings (
  key VARCHAR(191) PRIMARY KEY,
  value TEXT NOT NULL
);

-- Optional seed
INSERT INTO settings (key, value) VALUES
('site_title','Katalog'),
('wa_number','6280000000000')
ON CONFLICT (key) DO NOTHING;

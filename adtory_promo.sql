CREATE TABLE promotions (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255),
    price DECIMAL(12,2) NOT NULL,
    category VARCHAR(255) NOT NULL,
    rim_size VARCHAR(50) NOT NULL,
    material VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    pot INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- membuat index untuk kategori, tipe, dan size pot produk
CREATE INDEX idx_promotions_category ON promotions(category);
CREATE INDEX idx_promotions_type ON promotions(type);
CREATE INDEX idx_promotions_pot ON promotions(pot);

-- contoh sampel data 
INSERT INTO promotions (title, description, price, category, rim_size, material, type, pot) VALUES
('A1 GIC 4 POT TWIN BLOCK', 'Advanced 4 pot twin block caliper for R15-R17', 19000000, '4 POT TWIN BLOCK', 'R15-R17', 'Forged Aluminum Alloy', 'Twin Block', 4),
('A1 GT2 4 POT TWIN BLOCK', 'High performance 4 pot twin block for R16-R18', 19500000, '4 POT TWIN BLOCK', 'R16-R18', 'Forged Aluminum Alloy', 'Twin Block', 4),
('A6 4 POT TWIN BLOCK', 'Premium 4 pot twin block with improved braking', 22000000, '4 POT TWIN BLOCK', 'R15-R17', 'Forged Aluminum Alloy', 'Twin Block', 4),
('A1 GT 6 POT TWIN BLOCK', 'High-end 6 pot twin block for superior braking', 21000000, '6 POT TWIN BLOCK', 'R16-R19', 'Forged Aluminum Alloy', 'Twin Block', 6),
('A2 6 POT TWIN BLOCK', 'Professional grade 6 pot twin block', 23000000, '6 POT TWIN BLOCK', 'R16-R19', 'Forged Aluminum Alloy', 'Twin Block', 6),
('A3 6 POT TWIN BLOCK', 'Track-ready 6 pot twin block caliper', 24000000, '6 POT TWIN BLOCK', 'R16-R19', 'Forged Aluminum Alloy', 'Twin Block', 6),
('A5 6 POT TWIN BLOCK', 'Ultimate performance 6 pot twin block', 26000000, '6 POT TWIN BLOCK', 'R16-R19', 'Forged Aluminum Alloy', 'Twin Block', 6),
('A2 GT 8 POT TWIN BLOCK', 'Race-spec 8 pot twin block caliper', 27000000, '8 POT TWIN BLOCK', 'R18', 'Forged Aluminum Alloy', 'Twin Block', 8),
('A13 REAR CALIPER', 'High-performance rear caliper system', 23000000, 'REAR CALIPER', 'R17', 'Forged Aluminum Alloy', 'Rear Caliper', 4),
('A6 3 REAR CALIPER', 'Premium rear caliper for balanced braking', 25500000, 'REAR CALIPER', 'R17', 'Forged Aluminum Alloy', 'Rear Caliper', 4),
('ARC50420 4 POT MONOBLOCK CNC', 'Precision CNC machined 4 pot monoblock', 25000000, '4 POT MONOBLOCK', 'R18', 'Forged Aluminum Alloy', 'Monoblock', 4),
('ARC50122 6 POT MONOBLOCK CNC', 'Ultimate 6 pot monoblock for track use', 38000000, '6 POT MONOBLOCK', 'R18', 'Forged Aluminum Alloy', 'Monoblock', 6),
('P2 T7 MONOBLOCK', 'Professional race monoblock caliper', 44000000, '6 POT MONOBLOCK', 'R18', 'Forged Aluminum Alloy', 'Monoblock', 6);

-- function untuk update timestamp
CREATE OR REPLACE FUNCTION update_timestamp()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- function untuk update timestamp secara otomatis
CREATE TRIGGER update_promotions_timestamp
BEFORE UPDATE ON promotions
FOR EACH ROW
EXECUTE FUNCTION update_timestamp();
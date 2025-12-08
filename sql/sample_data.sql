-- sample_data.sql for HotelWave
USE hotelwave;

INSERT INTO usuarios (nome, email, senha_hash, papel) VALUES
('Joao Silva', 'joao@example.com', '$2y$10$examplehashplaceholder', 'CLIENT'),
('Maria Admin', 'admin@example.com', '$2y$10$examplehashplaceholder', 'ADMIN');

INSERT INTO quartos (numero, tipo, capacidade, preco, status) VALUES
('101', 'Single', 1, 80.00, 'AVAILABLE'),
('102', 'Double', 2, 120.00, 'AVAILABLE'),
('201', 'Suite', 4, 300.00, 'MAINTENANCE');

INSERT INTO reservas (usuario_id, quarto_id, data_checkin, data_checkout, quantidade_hospedes, status) VALUES
(1, 1, '2025-12-10', '2025-12-12', 1, 'BOOKED');


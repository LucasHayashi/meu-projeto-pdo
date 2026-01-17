CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (titulo, conteudo) VALUES
('Primeiro Post', 'Este é o primeiro post do tutorial PDO.'),
('Segundo Post', 'Aqui estamos listando dados do MySQL usando PDO.');
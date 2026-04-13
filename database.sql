-- ========================================
-- Banco de Dados: rede_conectada
-- Sistema de Gestão de Eventos e Inscrições
-- ========================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS rede_conectada;
USE rede_conectada;

-- ========================================
-- TABELA: categorias
-- Descrição: Armazena as categorias de eventos
-- ========================================
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- TABELA: usuarios
-- Descrição: Armazena informações de usuários (admin e participantes)
-- ========================================
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL, -- Hash da senha usando password_hash()
    tipo_usuario ENUM('admin', 'participante') DEFAULT 'participante',
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_tipo (tipo_usuario)
);

-- ========================================
-- TABELA: eventos
-- Descrição: Armazena informações dos eventos
-- ========================================
CREATE TABLE eventos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    data_evento DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    local VARCHAR(255) NOT NULL,
    capacidade_maxima INT NOT NULL,
    preco_ingresso DECIMAL(10, 2) DEFAULT 0.00,
    categoria_id INT NOT NULL,
    criado_por INT NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (criado_por) REFERENCES usuarios(id) ON DELETE SETRE RESTRICT,
    INDEX idx_categoria (categoria_id),
    INDEX idx_data (data_evento),
    INDEX idx_ativo (ativo)
);

-- ========================================
-- TABELA: inscricoes
-- Descrição: Tabela associativa - relaciona usuários com eventos
-- ========================================
CREATE TABLE inscricoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    evento_id INT NOT NULL,
    data_inscricao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('ativa', 'cancelada') DEFAULT 'ativa',
    presente BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_usuario_evento (usuario_id, evento_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_evento (evento_id),
    INDEX idx_status (status)
);

-- ========================================
-- DADOS DE TESTE
-- ========================================

-- Inserir categorias
INSERT INTO categorias (nome, descricao) VALUES
('Tecnologia', 'Eventos relacionados a tecnologia e inovação'),
('Educação', 'Workshops e seminários educacionais'),
('Networking', 'Eventos de networking e conexão profissional'),
('Cultura', 'Eventos culturais e artísticos'),
('Esportes', 'Atividades esportivas e competições');

-- Inserir usuários (senhas hash - todas com "12345")
-- Use: password_hash("12345", PASSWORD_BCRYPT)
INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES
('Administrador Sistema', 'admin@rede.com', '$2y$10$Z2XPw0lAp5WvZN8H3K7QJuM5L4N1O9P8Q7R6S5T4U3V2W1X0Y9Z8A7', 'admin'),
('João Silva', 'joao@rede.com', '$2y$10$Z2XPw0lAp5WvZN8H3K7QJuM5L4N1O9P8Q7R6S5T4U3V2W1X0Y9Z8A7', 'participante'),
('Maria Santos', 'maria@rede.com', '$2y$10$Z2XPw0lAp5WvZN8H3K7QJuM5L4N1O9P8Q7R6S5T4U3V2W1X0Y9Z8A7', 'participante'),
('Pedro Oliveira', 'pedro@rede.com', '$2y$10$Z2XPw0lAp5WvZN8H3K7QJuM5L4N1O9P8Q7R6S5T4U3V2W1X0Y9Z8A7', 'participante'),
('Ana Costa', 'ana@rede.com', '$2y$10$Z2XPw0lAp5WvZN8H3K7QJuM5L4N1O9P8Q7R6S5T4U3V2W1X0Y9Z8A7', 'participante');

-- Inserir eventos
INSERT INTO eventos (titulo, descricao, data_evento, hora_inicio, hora_fim, local, capacidade_maxima, preco_ingresso, categoria_id, criado_por, ativo) VALUES
('Workshop de PHP Avançado', 'Aprenda técnicas avançadas de programação em PHP', '2026-05-15', '09:00:00', '12:00:00', 'Sala 101 - Centro Tech', 30, 50.00, 1, 1, TRUE),
('Conferência de Inovação 2026', 'Tendências de tecnologia e inovação digital', '2026-06-20', '14:00:00', '18:00:00', 'Auditório Principal', 100, 100.00, 1, 1, TRUE),
('Networking de Profissionais', 'Conecte-se com outros profissionais da área', '2026-05-25', '19:00:00', '21:00:00', 'Hotel Plaza Centro', 50, 25.00, 3, 1, TRUE),
('Seminário de Educação Digital', 'Transformação digital na educação', '2026-06-10', '10:00:00', '12:00:00', 'Auditório Educação', 40, 30.00, 2, 1, TRUE),
('Maratona de Programação', 'Competição de programação com prêmios', '2026-07-05', '08:00:00', '17:00:00', 'Laboratório de Informática', 25, 0.00, 1, 1, TRUE);

-- Inserir inscrições de teste
INSERT INTO inscricoes (usuario_id, evento_id, status) VALUES
(2, 1, 'ativa'),
(2, 2, 'ativa'),
(3, 1, 'ativa'),
(3, 3, 'ativa'),
(4, 2, 'ativa'),
(4, 4, 'ativa'),
(5, 3, 'ativa'),
(5, 5, 'ativa');

-- ========================================
-- VIEWS ÚTEIS (Opcional)
-- ========================================

-- View para obter total de inscrições por evento
CREATE VIEW vw_inscricoes_por_evento AS
SELECT 
    e.id,
    e.titulo,
    COUNT(i.id) AS total_inscritos,
    e.capacidade_maxima,
    (e.capacidade_maxima - COUNT(i.id)) AS vagas_disponiveis
FROM eventos e
LEFT JOIN inscricoes i ON e.id = i.evento_id AND i.status = 'ativa'
GROUP BY e.id, e.titulo, e.capacidade_maxima;

-- View para relatório de participantes em um evento
CREATE VIEW vw_relatorio_participantes AS
SELECT 
    e.titulo AS evento,
    u.nome AS participante,
    u.email,
    i.data_inscricao,
    i.presente
FROM inscricoes i
INNER JOIN usuarios u ON i.usuario_id = u.id
INNER JOIN eventos e ON i.evento_id = e.id
WHERE i.status = 'ativa'
ORDER BY e.id, i.data_inscricao;

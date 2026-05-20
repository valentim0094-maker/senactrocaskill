-- ============================================================
-- SkillSwap - Script SQL Completo
-- Execute este arquivo no phpMyAdmin ou MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS skillswap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skillswap;

-- ------------------------------------------------------------
-- Tabela: usuarios
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id            INT          NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    senha         VARCHAR(255) NOT NULL,
    habilidades   TEXT         DEFAULT NULL,
    bio           TEXT         DEFAULT NULL,
    avatar        VARCHAR(255) DEFAULT NULL,
    creditos      INT          NOT NULL DEFAULT 10,
    data_criacao  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: agendamentos
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS agendamentos (
    id                  INT          NOT NULL AUTO_INCREMENT,
    id_usuario_origem   INT          NOT NULL,
    id_usuario_destino  INT          NOT NULL,
    habilidade          VARCHAR(150) NOT NULL,
    mensagem            TEXT         DEFAULT NULL,
    data_agendamento    DATETIME     NOT NULL,
    status              ENUM('pendente','confirmado','concluido','cancelado') NOT NULL DEFAULT 'pendente',
    data_criacao        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (id_usuario_origem)  REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario_destino) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabela: avaliacoes
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS avaliacoes (
    id           INT  NOT NULL AUTO_INCREMENT,
    id_avaliador INT  NOT NULL,
    id_avaliado  INT  NOT NULL,
    nota         TINYINT NOT NULL CHECK (nota BETWEEN 1 AND 5),
    comentario   TEXT DEFAULT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (id_avaliador) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_avaliado)  REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Dados de exemplo
-- ------------------------------------------------------------
INSERT INTO usuarios (nome, email, senha, habilidades, bio, creditos) VALUES
('Ana Souza',   'ana@exemplo.com',    '$2y$12$vZkRJO9YNZM3H2YQzU8oXuMzB7F5gD1p4eN6KwL3tR9sI0aO2jYci', 'Design Gráfico, Illustrator, Figma', 'Designer apaixonada por interfaces bonitas e funcionais.', 25),
('Bruno Lima',  'bruno@exemplo.com',  '$2y$12$vZkRJO9YNZM3H2YQzU8oXuMzB7F5gD1p4eN6KwL3tR9sI0aO2jYci', 'Python, Machine Learning, SQL',       'Desenvolvedor e cientista de dados com 5 anos de experiência.', 18),
('Carla Melo',  'carla@exemplo.com',  '$2y$12$vZkRJO9YNZM3H2YQzU8oXuMzB7F5gD1p4eN6KwL3tR9sI0aO2jYci', 'Inglês, Espanhol, Redação',           'Professora de idiomas e tradutora freelancer.', 30);
-- Senha dos 3 usuários de exemplo: "senha123"

INSERT INTO avaliacoes (id_avaliador, id_avaliado, nota, comentario) VALUES
(2, 1, 5, 'Ana é incrível! Me ensinou Figma em poucas horas.'),
(3, 2, 4, 'Bruno explica muito bem. Recomendo para quem quer aprender Python.'),
(1, 3, 5, 'Carla é uma professora excelente. Meu inglês melhorou muito!');

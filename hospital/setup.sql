-- Criar banco de dados
CREATE DATABASE avaliacao_hospital;

-- Tabela de perguntas
CREATE TABLE perguntas (
    id SERIAL PRIMARY KEY,
    pergunta TEXT NOT NULL,
    ativo BOOLEAN DEFAULT TRUE
);

-- Tabela de respostas
CREATE TABLE respostas (
    id SERIAL PRIMARY KEY,
    id_pergunta INT REFERENCES perguntas(id),
    resposta INT CHECK(resposta BETWEEN 0 AND 10),
    comentario TEXT,
    data_submissao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de administradores
CREATE TABLE admin (
    id SERIAL PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    senha_hash TEXT NOT NULL
);

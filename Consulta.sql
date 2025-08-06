/* Lógico_1: */

CREATE TABLE usuario (
    nome VARCHAR(60),
    email VARCHAR(60),
    senha VARCHAR(50),
    id INT PRIMARY KEY,
    nivel_acesso CHAR(1),
    situacao CHAR(1)
);

CREATE TABLE doacao (
    id INT PRIMARY KEY,
    data_doacao DATETIME,
    tipo CHAR(1),
    situacao CHAR(1),
    anonimo CHAR(1),
    fk_usuario_id INT,
    fk_detalhe_categoria_id INT
);

CREATE TABLE fotos_doacao (
    foto VARCHAR(255),
    id INT PRIMARY KEY,
    situacao CHAR(1),
    fk_doacao_id INT
);

CREATE TABLE instituicao (
    ie VARCHAR(20),
    razao_social VARCHAR(60),
    nome_fantasia VARCHAR(60),
    endereco VARCHAR(60),
    bairro VARCHAR(40),
    cidade VARCHAR(60),
    estado CHAR(2),
    cep VARCHAR(10),
    telefone VARCHAR(30),
    contato VARCHAR(60),
    site VARCHAR(60),
    logo_foto VARCHAR(255),
    quem_somos TEXT,
    cnpj_cpf VARCHAR(18) PRIMARY KEY,
    fk_usuario_id INT
);

CREATE TABLE categoria (
    id INT PRIMARY KEY,
    nome VARCHAR(60)
);

CREATE TABLE detalhe_categoria (
    descricao VARCHAR(60),
    id INT PRIMARY KEY,
    fk_categoria_id INT
);
 
ALTER TABLE doacao ADD CONSTRAINT FK_doacao_2
    FOREIGN KEY (fk_usuario_id)
    REFERENCES usuario (id)
    ON DELETE CASCADE;
 
ALTER TABLE doacao ADD CONSTRAINT FK_doacao_3
    FOREIGN KEY (fk_detalhe_categoria_id)
    REFERENCES detalhe_categoria (id)
    ON DELETE CASCADE;
 
ALTER TABLE fotos_doacao ADD CONSTRAINT FK_fotos_doacao_2
    FOREIGN KEY (fk_doacao_id)
    REFERENCES doacao (id)
    ON DELETE CASCADE;
 
ALTER TABLE instituicao ADD CONSTRAINT FK_instituicao_2
    FOREIGN KEY (fk_usuario_id)
    REFERENCES usuario (id)
    ON DELETE CASCADE;
 
ALTER TABLE detalhe_categoria ADD CONSTRAINT FK_detalhe_categoria_2
    FOREIGN KEY (fk_categoria_id)
    REFERENCES categoria (id)
    ON DELETE CASCADE;test
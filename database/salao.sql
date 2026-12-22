CREATE database salao_db;

create table usuarios(
    id int AUTO_INCREMENT,
    usuario varchar(50) not null,
    senha varchar(255) not null,
    nome_usuario varchar(255) not null,
    PRIMARY KEY(id)
);

create table servicos(
    id int AUTO_INCREMENT,
    servico varchar(255) not null,
    preco_servico DECIMAL(5,2),
    duracao_servico int not null,
    PRIMARY KEY(id)
);

create table pagamentos(
    id int AUTO_INCREMENT,
    id_agendamento int NOT NULL,
    valor_agendamento DECIMAL(5,2) not null,
    status_pagamento varchar(50) not null,
    PRIMARY KEY(id),
    FOREIGN KEY (id_agendamento) REFERENCES agendamentos(id)
    on delete cascade
    on update cascade
);


create table agendamentos(
    id int AUTO_INCREMENT,
    nome_cliente varchar(255),
    data_inicio DATETIME,
    data_fim DATETIME,
    status varchar(50),
    data_criacao DATETIME,
    valor_total DECIMAL (5,2),
    PRIMARY KEY(id)
);

CREATE table agendamentos_servicos(
    id int AUTO_INCREMENT,
    id_agendamento int not null,
    id_servico int not null,
    valor_total DECIMAL(5,2),
    PRIMARY KEY(id),
    FOREIGN KEY(id_agendamento) REFERENCES agendamentos(id)
    on delete CASCADE
    ON UPDATE CASCADE,
    FOREIGN KEY(id_servico) REFERENCES servicos(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

insert into usuarios (usuario, senha, nome_usuario) values ("admin", "$2y$10$XvE7FY/wtupBetWtmOHDoeAiQtr8V34Y.tZNnRH3e4bbFLDJrSi/C"
, "duh");

SELECT * from usuarios;

drop table pagamentos;
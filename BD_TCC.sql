create database BD_TCC;
 
use BD_TCC;
 
create table tb_produtor_rural
(
tb_id_produtor_rural int not null primary key auto_increment,
tb_email_produtor_rural varchar(255) not null,
tb_senha_produtor_rural varchar(255) not null,
tb_nome_produtor_rural varchar(255) not null,
unique (tb_id_produtor_rural, tb_email_produtor_rural)
);

create table tb_animal
(
tb_id_animal int not null primary key auto_increment,
tb_nome_animal varchar(255) not null,
tb_brinco_animal varchar(100) not null unique,
tb_foto_animal mediumblob,
tb_categoria_animal varchar(30) not null,
tb_raca_animal varchar(50) not null,
tb_data_nasc date not null,
tb_data_insem_animal date,
tb_peso_animal decimal(6,2),
tb_situacao_animal varchar(30) not null,
tb_obs_animal varchar(255),

fk_tb_produtor_rural_tb_id_produtor_rural int 
);

alter table tb_animal add constraint fk_tb_animal_2
foreign key (fk_tb_produtor_rural_tb_id_produtor_rural)
references tb_produtor_rural(tb_id_produtor_rural)
on delete restrict;

create table tb_leite
(
tb_id_leite int not null primary key unique auto_increment,
tb_qnt_leite decimal(6,2) not null,
tb_data_coleta_leite date not null,
tb_obs_leite varchar(255),
fk_tb_animal_tb_id_animal int 
);

alter table tb_leite add constraint fk_tb_leite_2
foreign key (fk_tb_animal_tb_id_animal)
references tb_animal(tb_id_animal)
on delete restrict;

create table tb_saude
(
tb_id_saude int not null primary key unique auto_increment,
tb_tipo_regist_saude varchar(30) not null,
tb_gravidade_saude varchar(30),
tb_tratamento_saude varchar(255),
tb_medicamento_saude varchar(100),
tb_data_ocorrencia_saude date not null,
tb_quarto_afetado_saude varchar(50),
tb_alteracao_leite_saude varchar(10),
tb_sinais_saude varchar(500),
tb_membro_afetado_saude varchar(50),
tb_problema_casco_saude varchar(50),
tb_dificuldade_andar_saude varchar(30),
tb_local_ferimento_saude varchar(100),
tb_data_inicio_saude date,
tb_data_proxima_saude date,
tb_data_fim_saude date,
tb_obs_saude varchar(500),
fk_tb_animal_tb_id_animal int
);

alter table tb_saude add constraint fk_tb_saude_2
foreign key (fk_tb_animal_tb_id_animal)
references tb_animal(tb_id_animal)
on delete restrict;

create table tb_reproducao
(
tb_id_reprod int not null primary key unique auto_increment,
tb_data_insem_reprod date not null,
tb_data_parto_reprod date not null,
tb_sexo_cria_reprod varchar(10) not null,
tb_peso_cria_reprod decimal(6,2),
tb_pai_cria_reprod varchar(50) not null,
tb_obs_reprod varchar(255),

fk_tb_animal_tb_id_animal int  
);

alter table tb_reproducao add constraint fk_tb_reproducao_2
foreign key (fk_tb_animal_tb_id_animal)
references tb_animal(tb_id_animal)
on delete restrict;
 
create table tb_atividade
(

tb_id_atividade int not null primary key auto_increment,
tb_titulo_atividade varchar(255) not null,
tb_desc_atividade varchar(255),
tb_categoria_atividade varchar(30) not null,
tb_data_atividade date not null,
tb_hora_atividade time,
tb_status_atividade varchar(30) not null default 'Pendente',
fk_tb_produtor_rural_tb_id_produtor_rural int not null,
fk_tb_animal_tb_id_animal int
);

alter table tb_atividade
add constraint fk_tb_atividade_1
foreign key (fk_tb_produtor_rural_tb_id_produtor_rural)
references tb_produtor_rural(tb_id_produtor_rural)
on delete restrict;

alter table tb_atividade
add constraint fk_tb_atividade_2
foreign key (fk_tb_animal_tb_id_animal)
references tb_animal(tb_id_animal)
on delete restrict;

create table tb_dados_animal 
(
id_dados int not null auto_increment primary key,
id_animal int not null unique,
proprietario varchar(255),
lote varchar(100),
localizacao varchar(255),
status_reprodutivo varchar(50),
data_concepcao date,
previsao_parto date,
reprodutor varchar(255),

constraint fk_dados_animal
foreign key (id_animal)
references tb_animal(tb_id_animal)
on delete cascade
);

create table tb_historico_peso (
    id_pesagem int auto_increment primary key,
    id_animal int not null,
    peso DECIMAL(8,2) not null,
    data_pesagem date not null,

    foreign key (id_animal)
    references tb_animal(tb_id_animal)
    on delete cascade
);

alter table tb_saude
add tb_aplicacao_concluida tinyint(1) NOT NULL DEFAULT 0,
add tb_tratamento_concluido tinyint(1) NOT NULL DEFAULT 0;

ALTER TABLE tb_produtor_rural
ADD tb_foto_produtor_rural MEDIUMBLOB NULL,
ADD tb_tipo_foto_produtor VARCHAR(30) NULL;

ALTER TABLE tb_produtor_rural
ADD tb_email_verificado TINYINT(1) NOT NULL DEFAULT 0,
ADD tb_token_verificacao VARCHAR(255) NULL,
ADD tb_validade_token DATETIME NULL;
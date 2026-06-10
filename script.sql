create database dbteste;
use dbteste;

create table tbteste(
cod_t int auto_increment primary key,
nome_t varchar(50) not null,
email_t varchar (50) not null,
senha_t varchar(150) not null,
sexo_t varchar(1),
dtna_t datetime
);

select * from tbteste;

insert into tbteste(nome_t, email_t, senha_t) value ('Bruno','ms268992@gmail.com','0000');


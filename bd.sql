create database personajes;

use personajes;

create table personaje
(
    id int not null primary key auto_increment,
    nombreCompleto varchar(100) not null,
    edad int null,
    altura int null, -- en cm
    peso float null -- en kg
);

insert into personaje(nombreCompleto, edad, altura, peso) values ('Himura Kenshin', 28, 158, 48);
insert into personaje(nombreCompleto, edad, altura, peso) values ('Kamiya Kaoru', 17, 155, 41);
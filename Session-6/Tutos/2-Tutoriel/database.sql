
create database if not exists blog_n1 default character set utf8mb4 collate utf8mb4_general_ci;
use blog_n1;


create table if not exists utilisateurs (
	id int auto_increment primary key,
	nom varchar(50) not null,
	prenom VARCHAR(50) not null,
	email varchar(100) not null unique,
	mot_de_passe varchar(255) not null
);

create table if not exists auteurs (
	id int auto_increment primary key,
	nom varchar(50) not null,
	prenom varchar(50) not null,
	image_profil varchar(255) default null
);

create table if not exists categories (
	id int auto_increment primary key,
	libelle varchar(50) not null,
	couleur varchar(20) not null default 'blue'
);

create table if not exists articles (
	id int auto_increment primary key,
	titre varchar(255) not null,
	contenu text not null,
	image varchar(255) default null,
	date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
	date_creation datetime not null default current_timestamp,
	categorie_id int not null,
	auteur_id int not null,
	constraint fk_article_categorie foreign key (categorie_id) references categorie(id) on delete cascade,
	constraint fk_article_categorie foreign key (auteur_id) references auteur(id) on delete cascade
);

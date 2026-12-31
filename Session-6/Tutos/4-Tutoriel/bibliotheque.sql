DROP DATABASE IF EXISTS bibliotheque;
create database bibliotheque;
use bibliotheque;

create table categories (
	id int auto_increment primary key,
	nom varchar(50) not null,
	description varchar(50)
);


create table livres (
	id int auto_increment primary key,
	titre varchar(100) not null,
	auteur varchar(100) not null,
	annee_publication int,
	prix decimal(6,2),
	disponible boolean,
	categorie_id INT,
	foreign key (categorie_id) references categories(id)
);

insert into categories (nom, description) values
('Informatique', 'Livres sur la programmation'),
('Roman', 'Romans et littérature'),
('Science', 'Livres scientifiques');

insert into livres (titre, auteur, annee_publication, prix, disponible, categorie_id) values
('PHP pour débutants', 'Jean Martin', 2022, 120, 1, 1),
('Apprendre SQL', 'Sara Ali', 2023, 150, 1, 1),
('Le Petit Prince', 'Antoine de Saint-Exupéry', 1943, 80, 1, 2),
('Les Misérables', 'Victor Hugo', 1862, 100, 0, 2),
('L’univers', 'Marc Dupont', 2021, 200, 1, 3),
('JavaScript moderne', 'Paul Bernard', 2024, 180.00, 0, 1),
('La science du vivant', 'Nadia Karim', 2020, 130.00, 1, 3);

select * from livres;
select titre, auteur from livres;
select * from livres where prix > 120;
select * from livres where disponible = 1;
select * from livres where annee_publication > 2020;
select * from livres where prix between 100 and 180;
select * from livres where titre like '%javascript%';
select * from livres order by prix desc;
select * from livres order by prix desc limit 3;
select count(*) as total_livres from livres;
select avg(prix) as prix_moyen from livres;
select max(prix) as prix_max from livres;
select categorie_id, max(prix) from livres group by categorie_id;
select count(*) from livres where disponible = 1;

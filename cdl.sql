create database ClubLecture; 

use ClubLecture;

create table utilisateurs(
    id_user int primary key AUTO_INCREMENT,
    username varchar(50) not null, 
    email varchar(100) not null unique,
    mot_de_passe varchar(255) not null, 
    role enum('administrateur','moderateur', 'membre') not null);

create table livre(
    id_livre int primary key AUTO_INCREMENT, 
    titre varchar(100) not null,
    nb_pages int not null,
    auteur varchar(100) not null,
    chemin_pdf varchar(255),
    cover varchar(255),
    date_ajout datetime default current_timestamp);

create table avis(
    id int primary key AUTO_INCREMENT, 
    commentaire text not null, 
    note int not null check (note >= 1 and note <= 5),
    id_user int,
    id_livre int,
    status enum('publie', 'en attente', 'refuse') not null,
    FOREIGN key (id_user) REFERENCES utilisateurs(id_user),
    FOREIGN key (id_livre) REFERENCES livre(id_livre));

create table progression_lecture(
    id_progression int primary key AUTO_INCREMENT, 
    id_user int,
    id_livre int,
    page_actuelle SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_solo (id_user, id_livre),
    FOREIGN KEY (id_user) REFERENCES utilisateurs(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_livre) REFERENCES livre(id_livre) ON DELETE CASCADE);
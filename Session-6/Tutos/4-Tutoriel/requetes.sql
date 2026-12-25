use blog_n1;

select * from articles;
select id, titre, date_creation,  image, categorie_id from articles;

select id, titre, date_creation, image, categorie_id from articles order by date_creation desc limit 6;

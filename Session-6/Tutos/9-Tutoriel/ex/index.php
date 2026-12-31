<?php

require_once 'db.php';

$sqlLivres = "
	select livres.id, livres.titre, livres.auteur, livres.annee_publication, livres.prix, livres.disponible, categories.nom as categorie
	from livres
	inner join categories on livres.categorie_id = categories.id
	order by livres.id ASC
";

$stmtLivres = $pdo->query($sqlLivres);
$livres = $stmtLivres->fetchAll();

$stmtCategories = $pdo->query("select * from categories order by id asc");
$categories = $stmtCategories->fetchAll();

require 'index-template.php';

?>

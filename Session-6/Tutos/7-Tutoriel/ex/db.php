<?php

$host="localhost";
$dbname = "blog_n1";
$username = "root";
$password = "test";

	$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

try
{
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
	echo "done...";

}
catch (PDOException $e)
{
	die("Erreur de connexion à la base de données : " . $e->getMessage());
}

$query_get_articles_by_categorie = "SELECT articles.titre, categories.libelle, articles.date_creation
FROM articles
INNER JOIN categories ON articles.categorie_id = categories.id;";

$stmt = $pdo->query($query_get_articles_by_categorie);

$get_articles_by_categorie = $stmt->fetchAll();

print_r($get_articles_by_categorie);

$query_get_articles_by_date = "select *
from articles
where articles.date_creation > 2022;";

$stmt1 = $pdo->query($query_get_articles_by_date);

$get_articles_by_date = $stmt1->fetchAll();

print_r($get_articles_by_date);

?>

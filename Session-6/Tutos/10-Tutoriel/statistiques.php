<?php
$articles = [
	["titre" => "Débuter avec PHP", "vues" => 120],
	["titre" => "Comprendre les tableaux", "vues" => 200],
	["titre" => "Astuces de code", "vues" => 80]
];

$totalVues = 0;

foreach ($articles as $article)
{
	$totalVues += $article['vues'];
}

?>

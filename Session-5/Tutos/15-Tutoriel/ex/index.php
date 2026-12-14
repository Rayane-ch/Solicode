<?php

function getBooks()
{
	$fichier = __DIR__ . '/data/livres.json';

	if (!file_exists($fichier))
	{
		return [];
	}

	$json = file_get_contents($fichier);

	$books = json_decode($json, true);

	return is_array($books) ? $books : [];
}

function countBooks($books)
{
	return count($books);
}

function availableBooks($books)
{
	$result = [];
	foreach ($books as $book)
	{
		if ($book['disponible'] === true)
		{
			$result[] = $book;
		}
	}
	return $result;
}

function booksWithCategoryFilter($books, $categorie)
{
	$count = 0;
	foreach($books as $book)
	{
		if($book['categorie'] === $categorie)
		{
			$count++;
		}
	}
	return $count;
}

function booksWithDateFilter($books, $annee)
{
	$result = [];
	foreach($books as $book)
	{
		if($book['annee'] > $annee)
		{
			$result[] = $book;
		}
	}
	return $result;
}

$allBooks = getBooks();
$totalBooks = countBooks($allBooks);
$available = availableBooks($allBooks);
$booksAfter2010 = booksWithDateFilter($allBooks, 2010);

$sciFiCount = booksWithCategoryFilter($allBooks, 'Science-fiction');
$essaiCount = booksWithCategoryFilter($allBooks, 'Essai');
$fantastiqueCount = booksWithCategoryFilter($allBooks, 'Fantastique');
$infoCount = booksWithCategoryFilter($allBooks, 'Informatique');

require 'index-template.php';

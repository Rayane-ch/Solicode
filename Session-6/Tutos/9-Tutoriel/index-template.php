<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Blog</title>
</head>
<body>
	<h1>Articles</h1>
	<?php foreach ($articles as $article): ?>
		<h2><?= htmlspecialchars($article['titre']) ?></h2>
		<p><?= htmlspecialchars($article['categorie_libelle']) ?></p>
	<?php endforeach; ?>
</body>
</html>

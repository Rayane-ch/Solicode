<!DOCTYPE html>
<html lang="fr">
<head>
	<title>Ma bibliothèque</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="container">
		<header>
			<div class="header-top">
				<div class="header-icon">📖</div>
				<div>
					<h1>Ma bibliothèque</h1>
					<p class="subtitle">Liste des livres publiés après 2010</p>
				</div>
			</div>

			<div class="stats">
			<span class="stat-pill">Disponibles : <?= count($available) ?> / <?= $totalBooks ?></span>
				<span class="stat-pill">Science-fiction : <?= $sciFiCount ?></span>
				<span class="stat-pill">Essai : <?= $essaiCount ?></span>
				<span class="stat-pill">Fantastique : <?= $fantastiqueCount ?></span>
				<span class="stat-pill">Informatique : <?= $infoCount ?></span>
			</div>
		</header>

		<main class="book-list">
			<?php foreach ($booksAfter2010 as $book): ?>
				<div class="card">
					<div class="card-left">
						<div class="card-icon">📘</div>
						<div>
							<div class="book-title"><?= htmlspecialchars($book['titre']) ?></div>
							<div class="book-meta"><?= htmlspecialchars($book['auteur']) ?> • <?= htmlspecialchars($book['categorie']) ?></div>
						</div>
					</div>

					<?php if ($book['disponible'] === true): ?>
						<span class="badge disponible"><span class="dot"></span> Disponible</span>
					<?php else: ?>
						<span class="badge emprunte"><span class="dot"></span> Emprunté</span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</main>
	</div>
</body>
</html>

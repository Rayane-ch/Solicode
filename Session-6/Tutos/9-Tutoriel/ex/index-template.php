<!DOCTYPE html>
<html>
<head>
	<title>Bibliothèque</title>
	<meta charset="UTF-8">
</head>
<body>
	<section>
		<h1>Liste des livres</h1>
		<?php foreach($livres as $livre): ?>
			<div class="card">
				<h3><?= htmlspecialchars ($livre['titre'])?></h3>
				<p>Auteur : <?= htmlspecialchars ($livre['auteur']) ?></p>
				<p>Année : <?= htmlspecialchars ($livre['annee_publication']) ?></p>
				<p>Prix : <?= htmlspecialchars ($livre['prix']) ?> DH</p>
				<p>Disponible : <?= $livre['disponible'] ? 'Yes' : 'No' ?></p>
				<p>Catégorie : <?= htmlspecialchars ($livre['categorie']) ?></p>
			</div>
			<hr>
		<?php endforeach; ?>
	</section>

	<section>
		<h1>Liste des catégories</h1>
		<?php foreach ($categories as $categorie): ?>
			<div class="card">
				<h3><?= htmlspecialchars ($categorie['nom']) ?></h3>
				<p><?= htmlspecialchars ($categorie['description']) ?></p>
			</div>
			<hr>
		<?php endforeach; ?>
	</section>
</body>
</html>

<!DOCTYPE html>

<html>
<head></head>
<body>
	<section>
		<h1>articles after 2022</h1>
		<?php foreach($get_articles_by_date as $article): ?>
		<div class="card">
			<h1><?= $article ["titre"]?></h1>
			<p><?= $article ["categorie_id"]?></p>
			<p><?= $article ["date_creation"]?></p>
		</div>
		<?php endforeach; ?>
	</section>
	<section>
                <h1>articles by UI/UX categorie</h1>
                <?php foreach($get_articles_by_categorie as $article): ?>
                <div class="card">
                        <h1><?= $article ["titre"]?></h1>
                        <p><?= $article ["categorie_id"]?></p>
                        <p><?= $article ["date_creation"]?></p>
                </div>
                <?php endforeach; ?>
        </section>
</body>
</html>

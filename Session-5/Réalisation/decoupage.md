# Plan d'actions découpé et ordonné — 3D Asset Vault (Sprint S5)

| Étape | Action technique | Fichier(s) cible(s) | Condition de validation |
| :--- | :--- | :--- | :--- |
| 1 | Concevoir le MLD complet de la plateforme 3D Asset Vault | `MLD.md` | Les 5 tables relationnelles (PK/FK) couvrent catalogue, avis et téléchargements. |
| 2 | Externaliser les catégories et les modèles 3D en JSON | `data/categories.json`, `data/models.json` | Les deux fichiers JSON sont valides et contiennent les 6 catégories et 10 modèles. |
| 3 | Créer le module de fonctions PHP réutilisables | `functions.php` | Lecture sécurisée (`__DIR__`, `file_exists`) et calcul du total et des modèles gratuits. |
| 4 | Connecter le contrôleur et tester l'affichage dynamique | `index.php`, `index-template.php` | Les 10 cartes, catégories et compteurs (`10` modèles, `2` gratuits) s'affichent sans erreur. |

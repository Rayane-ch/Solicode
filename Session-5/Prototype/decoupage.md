# Découpage ordonné des tâches — Prototype S5 (Portfolio)

| Étape | Action technique | Fichier(s) cible(s) | Condition de validation |
| :--- | :--- | :--- | :--- |
| 1 | Modéliser les données du Portfolio (MLD) | `MLD.md` | Les 4 tables relationnelles (PK/FK) sont définies. |
| 2 | Externaliser les projets au format JSON | `data/projects.json` | Le fichier JSON contient les 8 projets et est valide via `json_decode`. |
| 3 | Factoriser la lecture et les calculs en fonctions PHP | `functions.php`, `index.php` | Les fonctions chargent le JSON et calculent le total et les projets terminés. |
| 4 | Vérifier l'affichage dynamique dans le navigateur | `index-template.php` | Les 8 cartes, badges et statistiques s'affichent sans erreur PHP. |

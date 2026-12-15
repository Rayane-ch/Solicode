# MLD du Portfolio (Modèle Logique de Données)

## Schéma relationnel

- **CATEGORIE** (<u>id_categorie</u>, nom_categorie)
- **PROJET** (<u>id_projet</u>, titre, description, image, statut, *#id_categorie*)
- **TECHNOLOGIE** (<u>id_technologie</u>, nom_technologie)
- **PROJET_TECHNOLOGIE** (<u>*#id_projet*</u>, <u>*#id_technologie*</u>)

## Légende
- **Clé primaire (PK)** : soulignée (ex. `id_projet`).
- **Clé étrangère (FK)** : précédée de `#` (ex. `#id_categorie` relie chaque projet à sa catégorie).
- **Table d'association** : `PROJET_TECHNOLOGIE` gère la relation plusieurs-à-plusieurs (`N:N`) entre les projets et les technologies utilisées.

# MLD du Projet Fil Rouge — 3D Asset Vault

## Schéma relationnel complet

- **UTILISATEUR** (<u>id_utilisateur</u>, nom, email, mot_de_passe, role, date_inscription)
- **CATEGORIE** (<u>id_categorie</u>, nom_categorie)
- **MODELE_3D** (<u>id_modele</u>, titre, description, polygons, format_fichier, prix, icone, couleur, image_apercu, taille_fichier, licence, *#id_categorie*, *#id_utilisateur*)
- **AVIS** (<u>id_avis</u>, note, commentaire, date_avis, *#id_utilisateur*, *#id_modele*)
- **TELECHARGEMENT** (<u>id_telechargement</u>, date_telechargement, montant_paye, *#id_utilisateur*, *#id_modele*)

## Légende et règles de gestion
- **Clé primaire (PK)** : soulignée (ex. `id_modele`).
- **Clé étrangère (FK)** : précédée de `#`.
- Un `UTILISATEUR` (créateur) peut publier plusieurs `MODELE_3D` (`#id_utilisateur`), et un `MODELE_3D` appartient à une seule `CATEGORIE` (`#id_categorie`).
- Un acheteur peut évaluer un modèle via la table `AVIS` et l'acquérir via la table `TELECHARGEMENT`.

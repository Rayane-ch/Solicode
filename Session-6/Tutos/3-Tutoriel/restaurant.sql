USE restaurant;

SELECT nomPlat, prixPlat FROM Plat;

SELECT DISTINCT categoriePlat FROM Plat;

SELECT nomPlat, prixPlat FROM Plat ORDER BY prixPlat DESC LIMIT 3;

SELECT nomPlat AS plat, prixPlat AS prix, ROUND(prixPlat * 0.9, 2) AS prixRemise FROM Plat;

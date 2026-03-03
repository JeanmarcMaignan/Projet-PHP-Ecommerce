E-Commerce App-WebDev PHP MySQL (Module 8)

Type : Projet Capstone simplifié – Application e-commerce minimaliste
Format :Projet d’équipe (3 étudiants en parallèle + merge Git final)
Date limite : 02 mars 2026

Installation et démarrage
1. Pré-requis
- Installer XAMPP et activer :

  -Apache
  - MySQL
  - PHP
2-Disposer d’un navigateur web.
Étape 1 — Cloner le projet
bash
git clone git https://github.com/JeanmarcMaignan/Projet-PHP-Ecommerce.git
cd Projet_PHP_CoreDev_e-commerce-app

3-Placer le projet le plus proche possible du dossier :
C:\xampp\htdocs\Projet_PHP_CoreDev_e-commerce-app

Étape 2 — Créer la base de données

1. Ouvrir dans le navigateur :
http://localhost/phpMyAdmin
2. Cliquer sur Importer
3. Sélectionner le fichier :
ecommerce_db.sql
4. Cliquer sur Exécuter
La base de données sera créée automatiquement avec :
- Base : `ecommerce_db`
- Tables :
"products
"orders"
"order_items"
12 produits préenregistrés seront ajoutés.
Étape 3 — Configuration de la connexion
Ouvrir le fichier Config.php et ajuster si nécessaire :
php
$host = 'localhost';
$db = 'ecommerce_db';
$user = 'root';
$pass = '';
Schéma de la base de données

Table Products
"id" : INTEGER PRIMARY KEY AUTO_INCREMENT
"name" : VARCHAR(255)
"price" : DECIMAL(10,2)
"description" : TEXT

Table Orders
"id" : INTEGER PRIMARY KEY AUTO_INCREMENT
"customer_name" : VARCHAR(255)
"customer_email" : VARCHAR(255)
"delivery_address" : TEXT
"total_price" : DECIMAL(10,2)
"order_date" : TIMESTAMP
Table Order_Items
"id" : INTEGER PRIMARY KEY AUTO_INCREMENT
"order_id" : FOREIGN KEY → Orders
"product_id" : FOREIGN KEY → Products
"product_name" : VARCHAR(255)
"quantity" : INTEGER
"unit_price" : DECIMAL(10,2)

Insertion des 12 produits prédéfinis
sql
INSERT INTO products (id, name, price, description) VALUES
(1, 'Robe', 99.99, 'Robe de soirée ou événementielle'),
(2, 'Jean', 30.00, 'Confortable et moderne'),
(3, 'Hood', 20.50, 'Haut d’hiver pour homme'),
(4, 'Escarpins', 60.00, 'Chaussures de bureau ou soirée'),
(5, 'Luxure watch', 75.00, 'Élégante et pratique'),
(6, 'Veste', 120.00, 'Veste en cuir unisexe'),
(7, 'Purse', 75.00, 'Sac à main esthétique'),
(8, 'Legging', 29.99, 'Léger et confortable'),
(9, 'T-shirt', 19.99, 'Style streetwear casual'),
(10, 'Sneakers', 55.00, 'Chaussures confortables et stylées'),
(11, 'Ceinturon', 10.00, 'Ceinturon en cuir'),
(12, 'Mini skirt', 38.00, 'Throwback 1990');

Répartition du travail

Étudiant 1 - Produits et Interface

Branche Git : "feature/products"

Fichiers à créer :

- config.php
- header.php
- style.php
- product_detail.php

Fonctionnalités :

- Connexion PDO à la base de données
- Affichage des produits
- Page détail produit
- Navigation et CSS commun

Étudiant 2 — Gestion du panier (Session)

Branche Git :"feature/cart"

Fichiers à créer :

- add_to_cart.php
- cart.php

Fonctionnalités :

- Gestion panier avec `$_SESSION`
 Ajout / modification / suppression d’articles
- Calcul automatique du total

Étudiant 3 — Commande et base de données

Branche Git : "feature/checkout"

Fichiers à créer :
- checkout.php
- process_order.php
- order_confirmation.php

Fonctionnalités :

- Formulaire de commande avec validation
- Enregistrement transactionnel en base de données
- Numéro de commande affiché après validation

Exigences de sécurité obligatoires

- Utiliser Prepared Statements pour toutes les requêtes SQL
- Appliquer `htmlspecialchars()` pour la sortie HTML
- Valider les emails avec `filter_var()`
- Validation serveur de tous les champs requis
- Ne jamais afficher d’erreur SQL à l’utilisateur
- Utiliser `error_log()` pour journaliser les erreurs techniques

Checklist finale avant soumission

Tests locaux

Tous les produits s’affichent correctement
"product_detail.php?id=X" fonctionne

 Panier

- Ajoute au panier via session
- Modification quantité
- Suppression article

Commande

- Validation email
- Champs requis vérifiés
- Commande enregistrée dans BD
- Tables `orders` et `order_items` alimentées

 Sécurité

- Aucun message SQL visible
- Protection XSS
- Prepared statements
- Validation email
- Transaction BD dans `process_order.php`

Flux fonctionnel
Produit -> Panier -> Checkout -> Confirmation

Bonnes pratiques Git

- Code clair et commenté
- Noms de variables explicites
- Commits significatifs
- Historique Git propre
- Merge sans conflit

 Accès GitHub

L’instructeur comme collaborateur :lpognon.edu@gmail.com

Projet réalisé individuellement par Jean Marc MAIGNAN.

 Informations académiques

Auteur du cours : Louis Kerson Pognon
Institution :UEH – Faculté des Sciences (FRST)
Année académique : 2025-2026

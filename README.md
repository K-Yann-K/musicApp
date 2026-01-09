🎵 MusicApp — Projet Symfony (TP Validation)
📌 Objectif du projet

Ce projet a été réalisé dans le cadre d’un TP Symfony dont l’objectif est de démontrer la compréhension des bases du framework Symfony à travers la création d’une application complète, fonctionnelle et cohérente autour d’un thème imposé.

👉 Thème choisi :
Musique — Albums, Artistes, Playlists et Commentaires

Le projet n’a pas vocation à être graphiquement avancé, mais il est fonctionnel, structuré, sécurisé et conforme aux exigences.

🧩 Fonctionnalités demandées & implémentées
✅ 1. Entités et relations
-Artiste : name:string(255) / bio: text(peut être nulle) / photo ?
-Album : title:string(255) / releaseDate: datetime_immutable / son ? autre entité ?
-Playlist : title:string(255) / description: text(peut être nulle) / publique: booléen
-commentaire : content : text / createdAt: datetime_immutable
-User : firstName:string(255) / lastName:string(255) / email:string(255) / password:string(255)
-DemandeDeban : email:string(255) / response:text / status:string(50) / createdAt:datetime_immutable

relations que j'ai faite:
un artiste peut être un user ; un user peut être un artiste
un artiste peut avoir plusieurs albums : un album peut avoir un artiste ( dans la réalité projet commun mais je suis pas sur)
un user peut avoir plusieurs playlist ; une playlist peut avoir un user (1 propriétaire mais plusieurs abonnés à la playlist)
un user peut faire plusieurs commentaire ; un commentaire peut être fait par un user;
un album peut avoir plusieurs commentaire ; un commentaire peut être fait sur un album
un album peut être dans plusieurs playlis; une playlist peut avoir plusieurs albums
un user peut avoir plusieurs demandesdeban ; une demandedeban à un seul user

✅ 2. Fixtures

Des fixtures PHP ont été mises en place avec Faker :

Création d’un ADMIN

👑 Administrateur

Email : admin@example.com

Mot de passe : admin

Rôle : ADMIN

Accès : administration + gestion des demandes de débannissement

Création de plusieurs USER

👤 Utilisateur classique

Email : user1@example.com

Mot de passe : user

Rôle : USER

Accès : playlists, artistes, albums, commentaires, profil

(Les utilisateurs user2@example.com à user20@example.com existent également avec le même mot de passe)

Création d’un USER BANNED

🚫 Utilisateur banni

Email : BigFlo@example.com

Mot de passe : banned

Rôle : BANNED

Accès : page de demande de débannissement uniquement

Génération automatique :

artistes

albums

playlists

commentaires

relations cohérentes entre les entités

✅ 3. Authentification & rôles

L’application utilise le système de sécurité Symfony avec :

🎭 Rôles disponibles

ROLE_ADMIN

ROLE_USER

ROLE_BANNED

✅ 4. Affichage dynamique selon l’état de connexion

Dans la navigation :

👤 Utilisateur connecté

affichage du nom et prénom

bouton déconnexion

🔑 Utilisateur non connecté

bouton connexion

✅ 5. Affichage dynamique selon le rôle

ADMIN

accès à la zone d’administration

gestion des demandes de débannissement

USER

accès à son profil

accès aux playlists, artistes et albums

BANNED

message indiquant que le compte est banni

accès bloqué aux pages de l’application

accès uniquement à la page de demande de débannissement

✅ 6. CRUD des entités

Des CRUD complets ont été générés et sécurisés pour :

Artistes

Albums

Playlists

Commentaires

🔐 Sécurité des actions

Un artiste peut :

voir tous les artistes

modifier / supprimer uniquement son propre artiste

Un utilisateur ne peut créer qu’un seul artiste

Les formulaires sont protégés par CSRF

🚫 Gestion du bannissement (fonctionnalité bonus)
📝 Demande de débannissement

Un utilisateur banni peut accéder à un mini-sondage :

« Si tu veux être débanni, donne une musique honteuse que tu écoutes »

Lors de l’envoi :

une DemandeDeban est créée

un message humoristique s’affiche :

« BOUUUUH 😱 regardez-le, il écoute du … c’est trop la honte »

Le message disparaît automatiquement après un court délai.

🛠️ Administration des demandes

Dans la zone admin :

Liste des demandes de débannissement avec :

email

réponse

statut

Boutons :

Accepter → retrait du rôle ROLE_BANNED

Refuser → l’utilisateur devra refaire une demande

🏠 Navigation & accès

Boutons globaux :

Playlists

Artistes

Albums

Boutons conditionnels selon le rôle

Accueil accessible à tous

🧪 Base de données

PostgreSQL

Migrations Doctrine

Relations vérifiées et fonctionnelles

🚀 Lancer le projet en local
composer install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony serve
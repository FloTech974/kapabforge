# KapabForge

KapabForge c'est un site qui vend des formations pour apprendre à créer des jeux vidéo.

Le site a une partie publique et une partie administration.

## Ce qu'on peut faire sur le site

Partie publique :
- l'accueil avec les 4 dernières formations et les 4 dernières actualités
- la page des formations, triées par catégorie
- le détail d'une formation en onglets, avec les commentaires et la note en étoiles
- les actualités avec une pagination, le détail s'ouvre dans une modale
- un formulaire de contact qui envoie un mail
- l'inscription (avec un avatar si on veut), la connexion et une page profil

Partie admin :
- gérer les formations et les actualités (ajouter, modifier, supprimer, afficher ou masquer)
- gérer les commentaires (on peut masquer un commentaire et l'utilisateur est prévenu)
- gérer les utilisateurs (ajouter, activer ou désactiver, et le super admin peut promouvoir)

## Ce que j'ai utilisé

- Symfony 8.1 et PHP 8.4.27
- Doctrine avec MySQL (WAMP)
- Twig
- Tailwind et DaisyUI
- VichUploader pour les images
- KnpPaginator pour la pagination et le tri
- Symfony Mailer, et Mailpit pour tester les mails en local

## Installer le projet

Il faut avoir PHP 8.4, Composer, Node, MySQL et le Symfony CLI.

```
git clone https://github.com/FloTech974/kapabforge.git
cd kapabforge
composer install
npm install
```

La base de données s'appelle `kapabforge` (voir `DATABASE_URL` dans le `.env`).

```
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

Pour lancer le site :

```
php bin/console tailwind:build --watch
symfony serve
```

Pour voir les mails du formulaire de contact, il faut lancer Mailpit dans un autre terminal :

```
.\bin\mailpit.exe
```

Et après on les voit sur http://localhost:8025

## Les comptes pour tester

Tous les comptes des fixtures ont le mot de passe `password`.

| Rôle | Email |
|---|---|
| Super admin | admin2@example.com |
| Admin | admin@example.com |

Les autres utilisateurs sont créés au hasard avec Faker.

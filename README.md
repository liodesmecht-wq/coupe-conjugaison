# Coupe de la Conjugaison ⚽

Jeu de conjugaison sur le thème du foot pour un élève de 6e primaire.
Application web installable (PWA) qui fonctionne hors ligne.

- 30 matchs en 4 divisions : présent, imparfait, futur simple, passé composé, impératif, conditionnel présent, passé simple (3e personne)
- Questions de rappel régulières (erreurs passées et temps les plus faibles)
- Carnet tactique (règles), indices, corrections expliquées avec tableau de conjugaison
- Mini-jeux après chaque victoire : tirs au but, jongles, slalom
- Carnet du coach pour les parents (onglet Stats)

La progression est enregistrée sur l'appareil (localStorage).

## Installer sur le smartphone

1. Ouvrir l'adresse GitHub Pages dans Chrome (Android) ou Safari (iPhone).
2. Android : menu ⋮ → « Installer l'application ». iPhone : bouton Partager → « Sur l'écran d'accueil ».
3. Lancer l'appli une première fois avec internet : ensuite elle marche hors ligne.

## Déploiement sur OVH

Chaque modification poussée sur `main` est envoyée automatiquement sur l'hébergement OVH
(GitHub Action `Déploiement OVH`). Secrets à créer une fois dans Settings → Secrets and variables → Actions :

- `FTP_SERVER` : ex. `ftp.cluster0XX.hosting.ovh.net`
- `FTP_USERNAME` : identifiant FTP OVH
- `FTP_PASSWORD` : mot de passe FTP
- `FTP_DIR` : dossier cible, se terminant par `/`, ex. `www/jeux/conjugaison/`

## Compte Google (facultatif)

La progression peut être synchronisée via Firebase (connexion Google, base Firestore, formule gratuite Spark).
- Coller la configuration du projet dans `firebase-config.js`.
- Règles de sécurité Firestore : voir `firestore.rules` (chaque joueur ne lit et n'écrit que sa progression).
- Domaines autorisés (Authentication → Settings) : `liodesmecht-wq.github.io` et le domaine OVH.

Sans compte, tout fonctionne en local. Une sauvegarde manuelle (code à copier/coller) est disponible dans l'onglet Stats.

## Mettre à jour

Après une modification, incrémenter `VERSION` dans `sw.js` pour que les téléphones récupèrent la nouvelle version.

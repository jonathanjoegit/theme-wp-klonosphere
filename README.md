# Thème WordPress KLONOSPHERE

Thème sur mesure, sans plugin requis. Version 1.9.0.

## Modifier le contenu de la page d'accueil

Dans l'administration WordPress : menu **Page d'accueil**. Un onglet par zone du site, dans l'ordre de la page :

1. Haut et bas de page (logo, ligne sous le logo, mots du menu, ligne du pied de page)
2. Accueil (titre, texte, boutons, styles musicaux)
3. Histoire (renvoie vers la page « À propos »)
4. Services
5. Réseau (partenaires)
6. Actualités
7. Contact et formulaire
8. Réseaux et e-mails

Chaque onglet s'enregistre séparément. Les sections Histoire, Services, Réseau, Actualités et Contact
peuvent être masquées (case « Afficher cette section sur le site »). Le bouton
« Remettre les textes d'origine » ne touche que l'onglet affiché.

Ce qui ne se modifie pas dans cette page, car c'est du contenu WordPress classique :

| Contenu | Où le modifier |
|---|---|
| Texte de la section Histoire | Pages > À propos |
| Actualités | Articles (champs Extrait et Image mise en avant) |
| Logos et noms des partenaires | Médias / partenaires |

## Pour le développeur

- Les valeurs sont stockées avec `set_theme_mod( 'klo_' . $clé )` et lues avec `klo_opt( $clé )`.
- Les valeurs par défaut sont dans `inc/defaults.php`.
- La page d'administration est décrite dans `inc/home-admin.php` (fonction `klo_home_tabs()`).

Ajouter un champ modifiable :

1. Ajouter la clé et sa valeur par défaut dans `klo_defaults()` (`inc/defaults.php`).
2. Déclarer le champ dans l'onglet voulu de `klo_home_tabs()` (`inc/home-admin.php`).
3. L'afficher dans le gabarit avec `klo_opt( 'clé' )`, en échappant (`esc_html`, `esc_attr`, `esc_url`).

Types de champ disponibles : `text`, `textarea`, `lines` (une valeur par ligne), `html` (gras avec `**mot**`),
`link` (ancre `#services` ou URL), `url`, `email`, `number`, `image`.

## Historique

- 1.9.0 : nouvelle page d'administration « Page d'accueil » (remplace le Customizer). Tous les textes
  de la page d'accueil sont modifiables, sections masquables, nombre d'actualités réglable,
  logo remplaçable. Les réglages déjà saisis dans l'ancien Customizer sont conservés.

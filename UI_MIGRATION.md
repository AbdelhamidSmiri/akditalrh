# Refonte UI : checklist de migration

Branche : `feature/ui-redesign`. Système de design : voir `DESIGN.md` (racine).
Écran de référence : **Tableau de bord** (`app/View/Users/dashboard.ctp`).

## Comment migrer un écran

1. Le layout `default.ctp` fournit déjà le shell (rail desktop, barre d'onglets mobile, feuilles, toasts). La vue ne rend que son contenu.
2. Titre : `$title_for_layout` dans le contrôleur, ou `$this->assign('title', '…')` dans la vue. Sous-titre : `$pageSubtitle`. Boutons d'en-tête (desktop) : `$this->assign('pageActions', …)`.
3. Listes : une seule source de données, rendue en lignes `ui/request_row` (mêmes balises desktop et mobile). Si un vrai tableau est utile sur desktop, rendre le tableau **et** les lignes, puis masquer l'un selon le breakpoint.
4. Statuts : toujours `$this->Status->badge($etat)` ; jamais de badge codé en dur.
5. Icônes : `$this->Icon->svg('nom')` (Lucide, sprite local). Ajouter un nom dans `tools/build-icons.mjs`, puis lancer `npm run build`.
6. Formulaires : garder `$this->Form->create()` / `end()` à l'identique (jetons CSRF du composant Security). Ne changer que le balisage autour des champs.
7. Retirer les CDN de la vue (flatpickr, lightGallery, FullCalendar, jQuery) : copier la version figée dans `app/webroot/dist/vendor/`.
8. Une fois l'écran migré, supprimer les règles de `src/css/legacy.css` qu'il était le seul à utiliser.
9. Vérifier à 360, 390, 768, 1024 et 1440 px, en clair et en sombre. Tester l'envoi du formulaire, la validation et la redirection avec les 3 comptes de test.

## Écrans

> Depuis l’étape 6, **toutes** les vues non réécrites (Parc, Appartements, Paramètres…) passent par le pont `src/css/legacy.css` + `enhanceLegacyTables()` (mgr.js) : tableaux en cartes sur téléphone, boutons d’action, formulaires et fiches au style MGR, libellés de colonnes traduits. Les lignes ⏳ ci-dessous restent à réécrire à la main pour aller plus loin (composants dédiés).


| # | Écran | Fichiers | Rôles | État |
|---|---|---|---|---|
| 0 | Shell + système de design | Layouts/default.ctp, Elements/shell/*, src/css, src/js | tous | ✅ fait |
| 1 | Tableau de bord | Users/dashboard.ctp | Directeur, Agent, Admin | ✅ fait |
| 2 | Connexion + MFA | Users/login.ctp, mfa_verify.ctp, mfa_setup.ctp, mfa_disable.ctp, Layouts/login.ctp | tous | ✅ fait (QR MFA généré localement, plus de qrserver.com) |
| 3 | Billets : listes | Volreservations/agent_index, index, agence_index, agence_valider, agence_annuler | Directeur, Admin, Agence | ✅ fait (Elements/ui/flight_list) |
| 3 | Billets : création | Volreservations/add | Directeur, Admin | ✅ fait (sans CDN, dates natives) |
| 3 | Billets : détail + émission | Volreservations/view, agence_valide | tous | ✅ fait (sans lightGallery ni flatpickr) |
| 3 | Billets : édition | Volreservations/edit | Demandeur, Admin | ✅ fait |
| 4 | Hôtels : listes + création | Reservations/agent_index, index, add | Directeur, Admin | ✅ fait (Elements/ui/hotel_list, sans jQuery ni CDN) |
| 4 | Hôtels : détail | Reservations/view | Directeur, Admin | ✅ fait |
| 4 | Hôtels : édition | Reservations/edit | Demandeur, Admin | ✅ fait |
| 5 | Parc automobile : véhicules | Voitures/index, view, add, edit | Admin | ✅ fait (échéance et kilométrage par véhicule, projection de dépassement, `FleetHelper`) |
| 5 | Parc automobile : calendrier | Voitures/calendrier | Admin | ✅ fait (échéancier 12 mois rendu côté serveur ; FullCalendar, jQuery et moment retirés) |
| 5 | Parc automobile : cartes, badges, prix, requêtes | Cartecarburants/*, Tagjawazs/*, Referentiels/*, Parc/* | Admin | ✅ fait (formulaires via `Elements/ui/field` + `Elements/forms/*`) |
| 6 | Logements : liste, détail, confirmation | Appartements/index, view, success | Admin | ✅ fait (cartes photo, occupation lit par lit, filtre places libres / ville) |
| 6 | Logements : affectation | Beneficiaires/add, index | Admin | ✅ fait (3 étapes, recherche AJAX avec jeton CSRF, sans jQuery ni CDN) |
| 6 | Logements : création, modification | Appartements/add, edit | Admin | ✅ fait (photos : aperçu, ajout, suppression ; capacité ; aperçu de la carte) |
| 6 | Logements : reste | Beneficiaires/view, edit | Admin | 🟡 via le pont |
| 7 | Paramètres : utilisateurs (liste) | Users/index | Admin | ✅ fait (avatars, rôles, recherche) |
| 7 | Paramètres : hôtels (liste) | Hotels/index | Admin | ✅ fait (annuaire photo, filtre ville) |
| 7 | Paramètres : utilisateurs | Users/add, edit, view (profil) | Admin, tous pour leur profil | ✅ fait (règles du mot de passe en direct, MFA sur le profil) |
| 7 | Paramètres : rôles, sites, villes | Roles/*, Sites/*, Villes/* | Admin | ✅ fait (compteurs calculés côté serveur, champs échappés) |
| 7 | Paramètres : hôtels | Hotels/add, edit, view | Admin | ✅ fait (chambres et tarifs en feuilles, sans flatpickr ni modales Bootstrap) |
| 7 | Paramètres : reste | Chambres/* (pages autonomes) ; Hotelprices/index, view, add | Admin | 🟡 via le pont. Hotelprices/index, view et add sont du code mort (pas d’action index/view ; add écrit un `hotel_id` absent de la table) : à supprimer. |
| – | Pages publiques hôtels (accepter / refuser) | Layouts/vide.ctp + vues Reservations | hôtels (lien e-mail) | ⏳ |

## Dette restante (globale)

- [x] **Dates** : `AppFormHelper` remplace partout les listes jour/mois/année de Cake par des sélecteurs natifs (date, datetime-local, time). `'nativeDate' => false` pour garder l’ancien rendu sur un champ.

- [ ] **XSS** : les vues baked restantes (Chambres/*, Beneficiaires/view, edit) affichent encore des champs sans `h()`. Sites/index est corrigé.

- [ ] **Assignation de masse sur edit** : `VolreservationsController::edit()` et `ReservationsController::edit()` enregistrent tous les champs postés (statut, user_id, fichiers…). Les nouveaux formulaires n’envoient que les champs prévus, mais le serveur devrait limiter les champs par rôle (`fieldList`).

- [ ] **Font Awesome** : encore chargé en local (`css/fontawesome.css` + `webroot/webfonts`) pour les vues non migrées. Le supprimer quand plus aucune vue n'utilise `fa-`.
- [ ] **lucide.min.js** (358 Ko) : chargé seulement dans `vide.ctp`. Le remplacer par le sprite, puis supprimer le fichier.
- [ ] **CDN dans les vues** : Chambres/add + edit.
- [ ] Quand plus aucun CDN ne reste : resserrer la CSP dans `AppController::_sendSecurityHeaders()` (retirer cdn.jsdelivr.net, cdnjs, code.jquery.com, fonts.googleapis/gstatic, site-assets.fontawesome.com).
- [ ] **PWA** : `manifest.webmanifest`, icônes PNG 192 et 512 (générées depuis le logo), service worker qui ne met en cache que `/dist/` et `/img/`, jamais les pages authentifiées. Ajouter le type MIME `.webmanifest` dans `.htaccess`.
- [ ] `sidebar_styles.css` : n'est plus utilisé que par `vide.ctp` ; à supprimer après la migration des pages publiques.
- [ ] **Mode sombre** sur les vues non migrées : le pont `legacy.css` couvre les tableaux, cartes et champs ; les styles en ligne restants des anciennes vues restent clairs.

- [ ] **Photos d’appartements** : avant l’étape 8, `AppartementsController::add()` enregistrait les tableaux d’upload bruts dans `images` au lieu des noms de fichiers. Corrigé (add, edit, deleteImage), mais les appartements déjà créés n’affichent pas de photo : rechargez leurs photos via Modifier.

- [ ] **Données importées** : certains textes contiennent littéralement `??` à la place des accents (ex. statut `Bloqu??`, catégorie `Directeur P??le`). Ce n’est pas un problème d’affichage : il faut corriger ces valeurs en base.

- [x] **Photos orphelines** : `AppartementsController::delete()` efface maintenant les photos de l’appartement une fois la ligne supprimée. Les fichiers laissés par les suppressions antérieures restent dans `storage/files/appartements`.

- [ ] **Photo de chambre remplacée** : `ChambresController::edit()` enregistre la nouvelle photo mais laisse l’ancienne dans `storage/files/chambres`.
- [ ] **Hotelprices::edit()** : `delete_ids` vient du navigateur et n’est pas vérifié par rapport à l’hôtel. Réservé à l’admin, mais à restreindre aux tarifs des chambres de l’hôtel.

## Connexion avec Google

Bouton « Se connecter avec Google » sur la page de connexion (masqué tant que `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` sont vides).
Flux OpenID Connect côté serveur (`app/Lib/GoogleSignIn.php`, `UsersController::google_login()` / `google_callback()`), sans SDK JavaScript ni CDN.

- **Comptes** : seule une adresse Google égale à l’identifiant (username) d’un compte MGR existant peut se connecter. Aucun compte n’est créé.
- **MFA** : mêmes règles que la connexion par mot de passe (code TOTP si activé, activation imposée pour les rôles de `MFA_REQUIRED_ROLES`).
- **Contrôles** : state unique (10 min) contre le CSRF, nonce, émetteur, audience, expiration, e-mail vérifié par Google, domaines autorisés (`GOOGLE_ALLOWED_DOMAINS`), limitation des tentatives. Journal d’audit : `login_google_*` (sans le code dans l’URL).

À faire dans Google Cloud Console (client OAuth « Application Web ») :
- [ ] **URI de redirection autorisés** : `https://mgr.myakdital.ma/users/google_callback` (prod) et `http://localhost:8080/akditalmgr_after_design/users/google_callback` (local).
- [ ] **Code secret** : coller le code secret complet dans `.env` (`GOOGLE_CLIENT_SECRET`). Celui fourni est refusé par Google (`invalid_client`).
- [ ] **Écran de consentement** : type « Interne » si le domaine akdital.ma est un Google Workspace (seuls les comptes de l’organisation), sinon publier l’application.
- [ ] Sur le serveur : renseigner les variables `GOOGLE_*` de `.env.example`. `GOOGLE_CA_BUNDLE` seulement si PHP ne vérifie pas le certificat HTTPS de Google (erreur curl 60).

## Build

```
npm install          # une fois, en local
npm run build        # icônes + CSS + JS → app/webroot/dist (à committer)
```

Rien ne tourne côté serveur : `node_modules/` est ignoré, `app/webroot/dist/` est versionné.

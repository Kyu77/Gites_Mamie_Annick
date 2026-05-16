# TODO - Accueil Gîtes (lecture seule)

- [x] Mettre à jour `resources/views/welcome.blade.php` pour afficher une page d’accueil “Nos gîtes”
  - [x] Hero accueillant + emplacements photo (placeholders)
  - [x] Grid de cartes des gîtes actifs (lecture seule)
  - [x] Aucune action CRUD (modifier/supprimer/créer) pour non-admin
  - [x] Si `$isAdmin === true`, afficher uniquement un lien vers `/admin/gites`

- [ ] Vérifier visuellement la page d’accueil (`GET /`)
- [ ] Vérifier que l’affichage des photos est robuste (si format `photos` différent, ajuster)


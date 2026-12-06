# Debut collection deployment

From the existing Laravel application directory:

```sh
git pull --ff-only origin main
php artisan optimize:clear
php artisan migrate --force
php artisan db:seed --class=DebutTemplateSeeder --force
```

The migration installs Maison Bleu and the debut-specific questions without replacing existing wedding designs. The seeder is safe to rerun.

Public collection: /debut-invitation-templates
Sample preview: /templates/debut/maison-bleu-debut/preview

## Customer invitations

Do not commit real names, contacts, or photographs to this public repository.
Create a JSON file outside the application and web root (chmod 600) using the keys in config/debut.php. Download authorized portraits to a private directory; sort filenames with the preferred cover photo first. Import using an existing account as the owner:

```sh
php artisan debut:import /private/path/customer.json --owner=existing@example.com --slug=unique-debut-link --photos=/private/path/portraits
```

Import creates a draft by default. Review it and publish via My Invitations, or pass --publish when the customer has approved publication. Without --photos the design uses a typographic cover instead of fake customer photos. Up to twelve JPG/PNG/WebP images, 8 MB each. An existing slug is never overwritten. The customer owner can edit details and replace the gallery from My Invitations > Edit debut & photos.

The design includes a CSS perspective envelope opening and email RSVP link. It does not claim to contain a photorealistic video intro, automated RSVP database collection or premium checkout. Those require separate debut-specific integration.

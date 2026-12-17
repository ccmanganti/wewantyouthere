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

## Updating an existing customer's photos

Upload the portraits privately outside `public_html` and outside the Git checkout. Number filenames in the intended order, beginning with `01-` for the cover, `02-` for the letter portrait and `03-` for the wide feature photograph. Run:

```sh
php artisan debut:photos existing-debut-slug /private/path/portraits --owner=existing@example.com
```

The command validates the owner, file formats, dimensions and size, and only replaces the gallery after every new file is saved. It does not modify the invitation answers, ownership, slug or publication status. Do not commit customer photos to GitHub. The first three images have editorial placements and all photos appear in the gallery. The redesigned invitation adds a Philippines-time countdown, downloadable calendar event, click-triggered envelope, reduced-motion support and a mailto reply composer; the email is not sent until the guest sends it using their email app.

## Portrait performance

For existing customer invitations, prepare smaller 900-pixel WebP album and grid photographs from existing private files:

```sh
php artisan debut:optimize-photos existing-debut-slug --owner=existing@example.com
```

The command preserves original portraits, answers and ownership. Requires GD WebP support; originals remain available if a variant cannot be generated. New uploads generate variants automatically within a bounded image size. Published photos permit private browser caching for two minutes (not shared caches); draft photos remain non-cacheable. Every server request still checks publication status/owner before responding. The album warms its image layers after the introduction and does not request a new image on each revisit. A slow connection may still delay a previously unseen photograph; the old page stays visible until the next one is ready.

## Heritage visual layer

The Maison Bleu heritage layer adds inline botanical corner engravings, a personalized laurel medallion, purpose-built icons, a drawn calendar date mark and staggered fabric swatches. Portrait depth is limited to three visible image frames with bounded translation and a single scroll-scheduled animation frame. It starts after the introduction, uses the existing images, and is disabled for reduced motion, unsupported transform properties or a reported data-saving preference. Album fetching and opening timing are unchanged. No new public assets, database migration or package installation is needed for this release.

## Editorial v6 release

The guest invitation now has a full-width portrait showcase, layered botanical/typographic artwork, torn-paper edges, a responsive mixed-size gallery, native smooth section navigation and bounded scroll-linked motion. Published invitations embed Google Maps from the saved venue name and address (lazy loading); the directions link is independent of the iframe. Template previews use an illustrative map placeholder rather than loading a fictitious location. The address-derived map result is not a verified place ID. The gallery uses the existing album derivatives and opens the original photo in the lightbox. No changes to customer records, existing photos or schema are required. To verify deployment, check for `data-maison-edition="editorial-v6"` in the served invitation HTML.

## Gazette v7

The invitation now features a personalized commemorative newspaper and independently triggered one-shot section animations, including a stamped monogram, newspaper columns, calendar counters, venue medallions, ticket details, gallery prints and closing stationery. The envelope and persistent album image layers are unchanged. Uploaded photo dimensions are stored in the existing JSON media metadata; older invitations read image headers only, without decoding or resizing. Gallery and editorial frames match each photo's natural ratio; portrait and cinematic displays use contain fitting, with safe margins for parallax. The landscape feature chooses the first landscape photo if one exists. No reseeding, migration, or re-upload is required. Release marker: `data-maison-edition="gazette-v7"`.

## Duet v8

Each section's individual animated element waits until it enters the central viewport band, then waits approximately 200–260 ms before revealing. Fast scroll-past cancels the pending effect. Reduced-motion preferences are respected. Decorative scroll art has a wider motion range, with portrait translation limited by actual frame margins. Newspaper typography is respaced for narrow phones. The envelope presents the personalized text stationery first, then a second ivory portrait print from the existing optimized collection if it has loaded. If the photo is unavailable, the original short introduction completes without blocking. The two-card sequence takes about 4.4 seconds. No customer data changes or migrations are required. Release marker: `data-maison-edition="duet-v8"`.

## Flow v9

The original timed scroll reveals have been replaced by monotonic, scroll-distance-driven motion. A single animation frame scheduler uses untransformed layout coordinates, batches reads and writes, and settles parallax briefly without CSS transition restarts. The full invitation remains readable without motion. The envelope extracts a single overlapping stack, with the portrait above and behind the personalized invitation. Slow portrait requests fall back to the text-only opening without blocking. No customer data changes, asset re-upload, or migrations are required. Release marker: `data-maison-edition="flow-v9"`.

## Debut RSVP v10

The published debut invitation now posts a named guest's acceptance/decline and optional message directly to Laravel; it does not open an email client. One named invitee corresponds to one attending guest (zero when declined). The existing `invitation_rsvps` table is retained, with nullable notification tracking fields added by migration. The existing wedding entitlement rules remain unchanged; debut owners can access their saved responses via Guest RSVPs in My Invitations. Guest responses are saved before SMTP is attempted. The guest sees a recorded-response confirmation, not an inbox-delivery claim. The owner sees notification status. Failed notifications can be retried deliberately with `php artisan rsvp:retry RESPONSE_ID` (duplicate delivery is possible if SMTP originally accepted a message before an error occurred).

The sender remains `rsvp@wewantyouthere.com`. No separate SMTP configuration is needed: the application reuses its configured live transport, and excludes log-only mailers from successful delivery. If the existing default is log or array, it attempts the hosting server's local sendmail transport. This fallback may have weaker authentication or a rewritten sender, and is not used after an authenticated transport fails. The server's live mail configuration cannot be inferred from the Git repository. For an expiring, private test copy without editing `.env`, run `php artisan rsvp:mail-test YOUR_TEST_INBOX --copy-for=YOUR_DEBUT_SLUG`. After successful synthetic test acceptance, this enables a 24-hour BCC for that invitation only, stored in the application cache. Clear the cache to end the test copy sooner (or let it expire). The prior optional scoped environment settings are still supported for installations that already use them.

Deploy with `php artisan migrate --force`, `php artisan optimize:clear`, `php artisan view:cache`, compiled Blade syntax validation, and a check that the invitation returns HTTP 200. Run `php artisan rsvp:mail-test YOUR_TEST_INBOX` to send a synthetic email only to the test inbox (no RSVP row or real owner email). This verifies acceptance by the existing mail transport; inspect the received email and its SPF/DKIM/DMARC results. A successful send does not guarantee inbox placement. Release marker: `data-maison-edition="rsvp-v10"`.

## Studio v11: reusable debut editor

The shared `builtin_debut` renderer and owner editor support the same key details for every debut invitation: legal/full celebrant name, optional cover name, signature and monogram, parent/guardian, event title, date, times, venue, optional map search or pin coordinates, schedule, dress code, motif, custom swatches, host message, gift note, suggested RSVP deadline and reply instructions, optional traditions, newspaper headline, closing message, and an explicit private additional RSVP recipient. The account owner remains the primary RSVP recipient. Legacy contact fields are retained but are not silently promoted to recipients. Optional creative sections can be hidden independently; original style, motion, RSVP, and essential event details remain. Photo editing supports reordering, single-photo replacements/removal and additions up to 12 images. The role selectors use numbered final gallery positions; Automatic preserves the old placement logic. No new data columns are needed, as the settings use existing JSON answers and media metadata. The existing `DebutTemplateSeeder` may be run to register the additional event questions for the generic admin form; it uses firstOrCreate and does not overwrite existing invitations. Release marker: `data-maison-edition="studio-v11"`.

Authorized Superadmins can also open the same dedicated editor from the admin invitation list, including customer drafts. Existing invitation ownership, publication status, URL and guest responses are preserved on save.

## Traditions v12

Additional family members appear below the parent/guardian, and the reusable traditions editor supports 18 Bills. Each nonempty tradition renders as an accessible numbered list, with existing numeric prefixes removed before rendering. The section includes jump links and responsive cards. Client-specific updates can be passed privately via `php artisan debut:update SLUG --owner=OWNER_EMAIL --stdin` using a JSON object on standard input. This merges the event details (including individual photo roles) and validates the result without changing photos, the owner, publication state, slug or RSVP rows. Invalid selected photo numbers are rejected. Do not store customer names in the public repository. Release marker: `data-maison-edition="traditions-v12"`.

## Plus-one v13

An owner can enable `rsvp_plus_one` (0 or 1) in Guest information. Existing invitations default to invitee-only, with no change to previous RSVPs. If enabled, the optional full name of one companion is collected and stored in `invitation_rsvps.plus_one_name` (nullable). The server derives guest_count from attendance and the validated companion name: 0 for a decline, 1 for an acceptance alone, 2 for an acceptance with a companion. Guest-entered count fields are ignored. The wedding RSVP route cannot accept a debut submission. The form hides the companion field on decline and the guest list and both email formats display named companions. Deploy the additive migration using `php artisan migrate --force`, and enable the setting for the requested existing invitation using the private `debut:update` command. The existing sender and mail configuration remain unchanged. The synthetic `rsvp:mail-test` now demonstrates a two-person reply without creating a real RSVP. Release marker: `data-maison-edition="plus-one-v13"`.

## RSVP notification delivery and guest-list links

All debut and wedding RSVP notifications use the branded HTML/plain-text message, with the current response, plus-one where applicable, counts, and a prominent View all RSVPs link to the owner-only paginated guest list. The link uses the canonical APP_URL; sign-in remains required. The same link is available in My Invitations even if mail fails. Saved response rows and the existing sender are preserved; no migration is needed. A configured SMTP account matching rsvp@wewantyouthere.com is reused even when the default mailer is log/array, without changing the global mailer. Other existing live transports still apply; local sendmail is only a fallback, not proof of inbox delivery.

On the hosting server, run `php artisan rsvp:diagnose SLUG` to inspect the actual selected transport, recipient, counts, and up to 20 failed/stale pending response IDs without sending mail or exposing credentials. `php artisan rsvp:mail-test TEST_EMAIL --invitation=SLUG` sends a synthetic test including the real guest-list link but does not enable BCC or create a response. `--copy-for=SLUG` retains the previous 24-hour test BCC behavior. Retry an existing failed/stale pending response with `php artisan rsvp:retry RESPONSE_ID`. If mail was accepted but did not arrive, `--accepted` allows deliberate resend of that one response after confirmation. Do not bulk resend accepted notifications: duplicates are possible. Check safe classified failure reasons in application logs and actual provider delivery logs; accepted by transport is not the same as delivered to an inbox. If the only available delivery method is local server mail, an authenticated provider connection may be necessary to resolve delivery issues. No passwords should be printed or committed.

## Duplicate companion guard

The debut RSVP asks an attending guest to choose Just me (default) or Me and one companion. The companion input is disabled and hidden until explicitly selected, and a distinct name is required when selected. Matching primary/companion names (case and whitespace normalized, Unicode NFC when available) are rejected by the server, including legacy submissions; explicit solo replies ignore stray autofilled companion fields. Existing database rows are not silently modified. To inspect duplicates for one invitation, run `php artisan rsvp:repair-companions SLUG --owner=OWNER_EMAIL`. Add `--apply` and confirm only after reviewing any genuine same-name companions. The repair clears only matching companion values, fixes counts, and preserves response rows, other fields, unrelated invitations and notification status. It does not recover an unknown real companion name or resend mail. No migration is needed.

### Middle-initial variants and existing RSVP data

The duplicate guard now recognizes matching names with one omitted interior initial or periods after initials. It does not compare only surnames or remove full middle names, suffixes, or different initials. The repair command previews the saved primary and companion names and match reason in the private operator terminal; optionally use `--id=RESPONSE_ID` (repeatable) to limit the confirmed repair to reviewed rows. Existing data is not changed merely by deploying code. Run the scoped repair with `--apply` after checking the preview. True same-name companions must be verified before clearing them. Previously delivered emails are unchanged.

### RSVP guest-list pagination

The shared owner-only guest list uses a dedicated, responsive pagination view instead of Laravel's Tailwind-dependent default. Previous/Next and numbered links use relative paths to the same invitation, with a guest-list anchor. Controls appear above and below multi-page results; mobile shows the page number between two large touch targets. Invalid or out-of-range page requests are normalized to a valid page, and results use created_at plus ID for deterministic ordering. Counts still cover the full invitation. No RSVP rows or database schema are changed.

### Owner-only RSVP deletion

Each saved RSVP has a Delete link below the invitee name, accessible on narrow screens without scrolling to the far-right table columns. It opens an owner-only confirmation page showing the primary name, companion and count. A CSRF-protected DELETE request removes the selected response scoped to the invitation, then redirects to a valid guest-list page and recalculates all totals. Cancel is read-only. Both debut and paid wedding management use the same ownership and entitlement checks. No guest emails are sent by deletion; previously delivered messages cannot be recalled. Deletion is permanent and requires no schema change.

## Rose Reverie design and placeholders

A customer may opt into the dreamy pink-and-maroon visual edition using the private import JSON fields `"design_theme": "rose_reverie"` and `"placeholder_photos": "1"`. Both are editable in the dedicated debut editor. Existing invitations keep their classic theme and normal photo behavior when these keys are absent. The shared interactive renderer, envelope, RSVP, calendar, album and gallery remain the same. Placeholder artwork is generated locally in the view, contains no real portraits, and fills remaining positions up to six; actual uploads take priority. Turn placeholders off to display only real photos. A new customer's actual names and event details must stay in a private import outside the repository.

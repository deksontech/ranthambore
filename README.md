# Ranthambore Nature Camp Resort website

Plain PHP site with no database, framework or build step. It runs on any Hostinger plan with PHP 8.0 or newer.

## 1. Get the photos (once)

The photos are downloaded from the current live site. From this folder, in PowerShell:

```
powershell -ExecutionPolicy Bypass -File tools\download-images.ps1
```

The script saves about 55 photos (the Family Room photos are already in `assets/images/rooms/`) into `assets/images/`, resized to 1600px JPEGs. It skips files that already exist. Do this **before** you replace the live site, because the photos are fetched from it.

To swap a photo, replace the file in `assets/images/` and keep the same name. `tools/images.txt` lists each local file and where it came from.

## 2. Run it locally

You need PHP 8 (Laravel Herd includes it). From this folder:

```
php -S localhost:8000 route.php
```

Then open http://localhost:8000. `route.php` does what `.htaccess` does on Hostinger: clean URLs, 301 redirects and 404s.

## 3. Upload to Hostinger

1. Back up the current WordPress site: Hostinger → Websites → Backups.
2. In File Manager, move the old WordPress files out of `public_html` into a folder outside it (for example `old-wordpress`). Don't delete them yet.
3. Upload everything in this folder to `public_html`, including `.htaccess`. You can skip `README.md` and `tools/`.
4. Make sure the `data/` folder is writable (permissions 755). Enquiries are saved there as a backup.
5. Create the mailbox `info@ranthamborenaturecamp.com` in Hostinger Emails if it doesn't exist. PHP mail is sent *from* this address, and Hostinger rejects a From address that isn't a mailbox on the domain.
6. Send a test enquiry from the live site and check it arrives.
7. Submit `https://ranthamborenaturecamp.com/sitemap.xml` in Google Search Console.

## What to edit

| What | File |
|---|---|
| Phone numbers, email, WhatsApp, address, Facebook/Instagram | `includes/config.php` |
| Room names, descriptions, features, meal plans, photos | `includes/config.php` → `$ROOMS` |
| Check-in, cancellation and other policies | `includes/config.php` → `$POLICIES` |
| Menu | `includes/config.php` → `$NAV` |
| Journal posts | `content/posts/*.php`, one file per post. Copy an existing post to add a new one; it appears on the blog, home page and sitemap automatically. |
| Page text | the page's own file (`about.php`, `jungle-safari.php`, …) |
| Colours, fonts, spacing | `assets/css/style.css` (variables at the top) |

## Confirm with the client before launch

- **Policies.** Check-in/out times, children, cancellation and payment terms are typical values I wrote, not the client's. Edit `$POLICIES`.
- **Room photos.** The photos were matched to rooms by eye: orange bedding for Deluxe and the canvas interior for the Swiss tent. Family Room photos were supplied by the client. There is only one real tent photo, so the AC Swiss Camp needs more.
- **Chambal safari.** The page doesn't give a drive time or price. Add them if the client wants them shown.
- **Instagram and Google reviews.** Add the URLs in `config.php` if the client has them.

## How enquiries work

The form has two buttons:
- **Send enquiry** emails the details to `SITE_EMAIL` and shows a thank-you page. If the email fails, the guest is offered WhatsApp instead.
- **Send on WhatsApp** opens WhatsApp with the details already typed.

Every enquiry is also added to `data/enquiries.csv`. The folder is blocked from the web, so download the file through File Manager.

Spam protection: a hidden honeypot field, a 3-second minimum fill time, and a session token.

## Old URLs

All the old WordPress page and post URLs still work. These redirect permanently (301):

- `/site-seeing/` → `/sightseeing/`
- `/super-deluxe-room/` → `/family-room/` (room category replaced)
- `/how-to-reach-ranthambore-from-jaipur-delhi-mumbai/` → the best-time-to-visit post (it was a duplicate)
- `/ranthambore-national-park-tigers-population-famous-name/` → `…-famous-names/` (duplicate)
- `/wp-admin`, `/wp-login.php` → home

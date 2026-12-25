# Prodly Softwares website

The company website for https://www.prodlysoftwares.com. Plain PHP, with no build step and no database.

## Change the content

| What | Where |
| --- | --- |
| Email, phone, WhatsApp, address, social links | `site/inc/config.php` |
| Products, services, industries, process steps, photos | `site/inc/data.php` |
| Header, footer and shared sections | `site/inc/layout.php` |
| Home, about and other page text | the `index.php` in each folder of `site/` |
| Colours and layout | `site/assets/css/site.css` |

To add a product, copy the Prodly LMS entry in `PRODUCTS`. It then appears in the menu, the footer, and the home, services and products pages. Product links open in a new tab.

To add a service, add it to `SERVICES`, create `site/services/<slug>/index.php` like the others, and add the page to `site/sitemap.xml`.

**Set `email` in `site/inc/config.php` before going live.** The contact form delivers to that address and cannot send without it.

## Run it on your computer

    php -S localhost:8000 -t site

Needs PHP 8.0 or newer with the mbstring extension.

## Put it live (Namecheap cPanel)

The contents of `site/` go into `public_html`. In cPanel, open **Git Version Control**, create a repository from this one's clone URL, then use **Manage > Pull or Deploy > Update from Remote**, then **Deploy HEAD Commit**. The steps are in `.cpanel.yml`. Deploying adds and overwrites files; it does not delete any.

You can also upload the contents of `site/` to `public_html` with File Manager.

If the Namecheap parking page still shows, remove its index file from `public_html`.

## Photos

From [Unsplash](https://unsplash.com/license), free for commercial use with no attribution required. They load from Unsplash's image servers.

Photographers: Lyubomyr Reverchuk (team), Amélie Mourichon (sketch), Arnold Francisca (code), Tran Mau Tri Tam (phone), Taylor Vick (servers), Jordan Harrison (cables), Jakub Żerdzicki (AI), Juanjo Jaramillo (testing), BaljkanN4 (support), Fajar Herlambang STUDIO (classroom), Hendrik Cornelissen (train), Nappy (health), Clay Banks (shop), NordWood Themes (touch).

Font: Figtree, SIL Open Font License. Icons: Lucide, ISC licence.

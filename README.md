# Prodly Softwares website

The company website for https://www.prodlysoftwares.com. Plain PHP, with no build step and no database.

## Change the content

| What | Where |
| --- | --- |
| Email, phone, WhatsApp, address, social links | `site/inc/config.php` |
| Products, portfolio, services, industries, process steps, photos | `site/inc/data.php` |
| Header, footer and shared sections | `site/inc/layout.php` |
| Home, about and other page text | the `index.php` in each folder of `site/` |
| Colours and layout | `site/assets/css/site.css` |

To add a product, copy the Prodly LMS entry in `PRODUCTS`. It then appears in the menu, the footer, and the home, services and products pages. Product links open in a new tab.

To add a site to the portfolio, copy an entry in `WORK` and put a 1200 x 648 screenshot in `site/assets/img/`. It then appears on the portfolio and home pages.

To add a service, add it to `SERVICES`, create `site/services/<slug>/index.php` like the others, and add the page to `site/sitemap.xml`.

The contact form delivers to `email` in `site/inc/config.php`. That mailbox must exist in cPanel under **Email Accounts**.

## Run it on your computer

    php -S localhost:8000 -t site

Needs PHP 8.0 or newer with the mbstring extension.

## Publishing

Every push to `main` is published by GitHub Actions (`.github/workflows/deploy.yml`). It checks the PHP files, uploads the contents of `site/` to `public_html` over encrypted FTP, then confirms the live site shows the new version. Runs are listed under the **Actions** tab.

Publishing only adds and overwrites files that are in `site/`. It never deletes, so if you remove a page here, delete it in cPanel too. Changes made directly in cPanel are overwritten by the next publish.

It needs three repository secrets, under **Settings > Secrets and variables > Actions**:

| Secret | Value |
| --- | --- |
| `FTP_HOST` | The hosting server's name, for example `premium123.web-hosting.com` |
| `FTP_USER` | A cPanel FTP account whose directory is `public_html`, for example `deploy@prodlysoftwares.com` |
| `FTP_PASSWORD` | That account's password |

## Photos

From [Unsplash](https://unsplash.com/license), free for commercial use with no attribution required. They load from Unsplash's image servers.

Photographers: Lyubomyr Reverchuk (team), Amélie Mourichon (sketch), Arnold Francisca (code), Tran Mau Tri Tam (phone), Taylor Vick (servers), Jordan Harrison (cables), Jakub Żerdzicki (AI), Juanjo Jaramillo (testing), BaljkanN4 (support), Fajar Herlambang STUDIO (classroom), Hendrik Cornelissen (train), Nappy (health), Clay Banks (shop), NordWood Themes (touch).

Font: Figtree, SIL Open Font License. Icons: Lucide, ISC licence.

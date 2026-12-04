# Changelog

## 0.4.2

Search fixes from the December 2026 site audit (`inc/audit-fixes.php`):

- 301 redirects for old Hebrew addresses (previously WordPress guessed the English page) and for the pre-WordPress `.asp` pages.
- Unknown `/he/` addresses no longer redirect to English pages.
- Working Hebrew sitemap: renamed the provider to `dakhebrew` (`dak-hebrew` produced a 404 sitemap).
- Email disclaimer removed from the sitemap; author archives redirect home.
- hreflang return links on the Johannesburg, Complex travel, Mauritius and Zanzibar pages.
- English pages print one canonical link (WordPress was adding an identical second one).
- Hebrew pages: single set of canonical/description/hreflang tags, `og:locale` he_IL, canonical and description on the ETA-IL and SARS pages, Hebrew title on the SARS page.
- Default 1200×630 share image (`assets/images/dak-share-1200x630.jpg`); smaller Israel share photo.
- `lang="en-ZA"` on English pages.
- Full office address in the footer, contact page and TravelAgency schema.
- "Mauritius or Zanzibar holiday" enquiry type; privacy line under the enquiry form.
- Travel Updates lists the SARS and ETA-IL guidance until dated articles exist.

## 0.4.1

- Repositioned the homepage hero around “Complex travel, handled properly.”
- Added direct quote and WhatsApp conversion actions.
- Added trust-line credentials in the hero.
- Added consultation/coastline hero artwork with WordPress Customizer override support.
- Added final responsive hero styling for desktop, tablet and mobile.
- Added implementation and staging notes.

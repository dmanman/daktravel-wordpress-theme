# Changelog

## 0.4.7

- Fixed the question-and-answer sections on the six Israel flight pages and the Mauritius and Zanzibar pages. Rows without a number put the question in the narrow number column (54 px on desktop, 34 px on phones), one word per line. These rows now use `dak-feature-row--qa`: question and answer side by side on desktop, stacked on phones (`assets/css/luxury-simple.css`).

## 0.4.6

Hebrew South Africa–Israel flight pages (checked December 2026):

- Hebrew airline table on /he/flights-to-south-africa/ (Israel to South Africa) and /he/flights-to-israel-from-south-africa/ (South Africa to Israel), from the same dated list as the English tables. Hebrew names, hubs, journey times and notes live in `daktravel_israel_connections_he()` in `inc/israel-routes.php`.
- Ethiopian Airlines via Addis Ababa featured first, with a Hebrew facts panel written for travellers leaving Israel.
- "Before you fly" section on the Hebrew flights page: Ben Gurion check-in time, the 90-day visa exemption for Israeli passports, the SARS traveller declaration and changing to a domestic flight in Johannesburg.
- New Hebrew title and description for the flights page, naming Ethiopian via Addis Ababa.
- Table styles support right-to-left: text aligns to the start of the line and the gold "most booked" marker sits on the right.
- Fixed the Hebrew header logo, which rendered 600 px wide on tablets; it now uses the same logo classes as the English header.

## 0.4.5

- Removed the office street address from the English and Hebrew footers, the contact page, the TravelAgency schema (now Johannesburg, Gauteng only) and the Johannesburg flights page. The Hebrew homepage review button now opens the Business Profile instead of a Maps search for the address.

## 0.4.4

South Africa–Israel flight pages rewritten around real routes (checked December 2026):

- New airline table on the routes guide and on the Johannesburg, Cape Town, Durban and Israel-to-South Africa pages. One dated list in `inc/israel-routes.php` feeds every table; edit it and the "checked" month when airlines change.
- Ethiopian Airlines via Addis Ababa featured first as the route D.A.K books most, with a facts panel (flights from each city, journey time, Addis Ababa transit, baggage, kosher meals).
- Etihad, Lufthansa/SWISS, Air France/KLM and British Airways listed as alternatives. Emirates (no Tel Aviv connection since October 2026) and Turkish Airlines (no Tel Aviv flights since October 2023) shown as suspended.
- Cape Town and Durban pages explain which airlines fly from each airport and when to connect through Johannesburg.
- Israel-to-South Africa page: Ben Gurion arrival time, the 90-day visa exemption for Israeli passports, the SARS declaration and changing to a domestic flight in Johannesburg.
- Removed the "we don't publish airline schedules" answers; new titles and descriptions for all six pages.
- Table styles (`assets/css/israel-routes.css`) load only on the five pages with a table.

## 0.4.3

- Homepage headline leads with the South Africa–Israel specialism: "South Africa–Israel travel, handled properly."; the lead opens with "Since 2006". Headline sizes tuned so the buttons stay on the first screen.
- Google review bar: "Read our Google reviews" now opens the D.A.K Business Profile (it was a Maps search), plus a "Leave a review" button.
- Short links: `/review/` opens Google's write-a-review form, `/reviews/` the Business Profile (`inc/reviews.php`).
- Footer: "Review us on Google" link.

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

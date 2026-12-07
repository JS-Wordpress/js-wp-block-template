=== JS WP Block Template ===

Contributors: totoluto
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

An outdoor-inspired block theme for Jungschar groups in Switzerland.

== Description ==

A lightweight block theme with playful headings, readable body text, a blue/ink/neutral
palette, local fonts, responsive navigation and editable WordPress layouts. No companion plugin is
required. Forms, planning and other operational features belong in an optional plugin.

== Getting started ==

1. Install and activate the js-wp-block-template theme.
2. Set your site name under Settings > General. Choose the site's language there too.
3. Open Appearance > Editor to change the Site Logo, navigation, header and footer.
4. Use Styles to adjust the palette and typography. Recheck contrast after changing colours.
5. Create a page and choose the Page without title template. Insert the Jungschar homepage
   pattern from the Jungschar pages category. It includes one H1, an introduction, activities,
   meeting/first-visit information and a latest-news Query block.
6. Select that page as the static homepage under Settings > Reading. Select a separate page
   as your posts page if needed. Posts, archive and search queries retain their own context.
7. Edit the landing page in the ordinary Gutenberg page editor: text, photos, Cover focal
   point/height/overlay, buttons, section colours and Columns are native, unlocked blocks.
   Replace all bracketed age, meeting-place and contact placeholders with real information.
8. Replace the sample photographs with your group's own suitable, permission-cleared media.
   The distributed photographs are generic examples, not photographs of a Swiss local group.
   Header/footer/navigation are edited in Appearance > Editor; fonts and palette in Styles.

If Settings > Reading is left on Your latest posts, the default homepage also shows the
Jungschar introduction before the inherited posts query. A separately selected posts page
shows only the news index. The theme does not create pages or menus on activation.

== Frequently Asked Questions ==

= How do translations work? =

The text domain is js-wp-block-template. Theme strings and pattern metadata are ready for
translation, and a POT template and German (Switzerland) translation are included in languages/.
WordPress core supplies translated navigation, search, date and comment labels.
Use German (Switzerland) / de_CH to load the bundled catalogue.
User-authored pages and already-inserted patterns are saved content: changing the site
language does not translate that content. A multilingual content workflow is separate.

= Do I need JS Tools? =

No. All shipped layouts use WordPress core blocks. Future JS Tools blocks can inherit the
palette, fonts and spacing presets. Shared colour tokens are --wp--custom--color--accent,
--wp--custom--color--ink and --wp--custom--color--paper.
The theme does not register operational data types, forms or custom blocks.

= What should I check before updating from 1.0? =

Back up your files and database. Saved Site Editor templates and template parts take
precedence over theme files; review them individually before resetting any customisation.
No database content is rewritten or reset automatically.

The old local-group logos are no longer distributed. Upload your own logo to the Media
Library and replace any saved Image blocks that reference assets/images/logo.png or
assets/images/besj-logo.png before updating. Site Logo now uses the site's own identity.
The sample JPEG paths remain available but contain new CC0 photographs. The existing
jstemplate/ pattern identifiers and original colour/font preset slugs are retained.

= Does the theme load remote resources or collect information? =

No theme scripts, fonts or photographs are fetched from third parties. All distributed
assets are local. The theme adds no tracking, email service, external embeds or telemetry.

== Changelog ==

= 1.1.0 =
* Updated the theme schema and tested-version metadata for WordPress 7.1.
* Repaired posts, single articles, archives, search, pagination and 404 recovery.
* Rebuilt valid, translatable patterns with site-owned identity and no local affiliations.
* Added main landmarks, core skip-link targets, accessible text colours and focus styles.
* Refined the responsive header, editorial photo layouts, typography and content spacing.
* Replaced unverified demo assets with documented CC0 photographs and OFL font sources.
* Added source/integration checks and release packaging instructions.

= 1.0.0 =
* Initial release.

== Resources ==

Theme code and original layout/CSS: Copyright 2025-2026 totoluto, GPLv2 or later.
The full GNU GPL version 2 is included in COPYING.

Montserrat: Copyright 2024 The Montserrat.Git Project Authors, SIL Open Font License 1.1.
Source: https://github.com/google/fonts/tree/main/ofl/montserrat
Licence: assets/fonts/OFL-Montserrat.txt
The upstream variable TTF was converted to local WOFF2 without subsetting.

Sour Gummy: Copyright 2018 The Sour Gummy Project Authors, SIL Open Font License 1.1.
Source: https://github.com/google/fonts/tree/main/ofl/sourgummy
Licence: assets/fonts/OFL-Sour-Gummy.txt
The upstream normal variable TTF was converted to local WOFF2 without subsetting.

assets/images/banner.jpg: Forest clearing photograph, Juan Pablo Martinez Gamboa, CC0 1.0.
Source: https://wordpress.org/photos/photo/1156a73ff5/
Original: https://pd.w.org/2026/08/1156a73ff549e8847.92956793.jpg

assets/images/asset1.jpg: Campfire photograph, iruiz90693, CC0 1.0.
Source: https://wordpress.org/photos/photo/776adafbc6/
Original: https://pd.w.org/2026/10/776adafbc678ad79.29008764.jpg

Photo licence: https://creativecommons.org/publicdomain/zero/1.0/
Photographs were resized and JPEG-compressed, with embedded metadata removed.
The screenshot shows the actual theme with demonstration content; photo/font licences
above also cover the assets visible in it. Original demonstration text in the screenshot is supplied under GPLv2 or later.

== Copyright ==

This theme is free software: you can redistribute it and/or modify it under the terms of
the GNU General Public License as published by the Free Software Foundation, either
version 2 of the License, or (at your option) any later version.

This theme is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
See COPYING for the full licence. Bundled third-party resources retain their own licences.

# Footer credit logos

All three marks are used as small supporting icons next to written names, in
`currentColor`, in line with each brand's guidance for compact use.

## wordpress.svg — WordPress (WordPress.org)

Official **W Mark** from the WordPress.org Graphics & Logos page:

https://wordpress.org/about/logos/

Vector source: `https://s.w.org/style/images/about/WordPress-logotype-wmark.pdf`
(the official download is PDF; converted to SVG with pdftocairo and recolored
to `currentColor`). The same W is also published as the Dashicons `wordpress`
icon (GPLv2) at https://github.com/WordPress/dashicons — the paths here come
from the official brand PDF, not Dashicons.

## studio.svg — WordPress Studio

Official Studio app mark as published on the WordPress Studio website:

- SVG: https://wordpress.studio/wp-content/themes/studio/assets/icons/favicon.svg
- PNG: https://wordpress.studio/wp-content/uploads/2026/10/studio-logo.png

A rounded square with the WordPress W. Here the badge fills with
`currentColor` and the W is knocked out so the pink footer shows through,
matching the official light-on-dark app icon in monochrome.

## wordpress-com.svg — WordPress.com

Official assets from the WordPress.com Press page (Brand logos & guidelines):

https://wordpress.com/press/

- Symbol (the circular W, same letterform as WordPress.org):
  `https://wordpress.com/wp-content/uploads/2024/11/wordpress-com-symbol.png`
- Pill Symbol (the compact WP.com treatment: a filled circle with the W
  reversed out): `https://wordpress.com/wp-content/uploads/2024/11/wordpress-com-pill-symbol.png`

WordPress.com does not publish a different letterform from the WordPress W.
Its official *symbol* is that W; its official *pill symbol* is the W inside
a filled circle. This file follows the pill symbol so the three footer icons
stay distinct, drawn with the official W-mark paths.

## carm.png — Región de Murcia (timeline role badge)

Rendered at 128×128 (transparent) from the Wikimedia Commons SVG
`Escudo-ca-murcia.svg` (coat of arms of the Región de Murcia, by Pedro A. Gracia
Fajardo, released under **CC0**):

https://commons.wikimedia.org/wiki/File:Escudo-ca-murcia.svg

It replaces the old 48×48 PNG that looked soft on retina screens. The timeline
block (plugin) still points at its own 48×48 copy; `inc/audit-fixes.php` swaps the
URL for this one at render time.

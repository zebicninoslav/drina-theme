<div align="center">

# Drina

**A premium WordPress block theme for outdoor & handmade goods stores.**

Built entirely on `theme.json`, block patterns and style variations, with first-class WooCommerce support.

[**▶ Try the live demo**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/zebicninoslav/drina-theme/main/playground/blueprint.json) · [Download](https://github.com/zebicninoslav/drina-theme/archive/refs/heads/main.zip) · [Author](https://zebicninoslav.github.io/)

![Drina theme screenshot](screenshot.png)

</div>

## Highlights

- **Full Site Editing.** Every template, header and footer is editable in the Site Editor. No page builder, no lock-in.
- **9 block patterns.** Hero, features, categories, products, story, testimonial, journal, newsletter and FAQ, all translation-ready.
- **3 style variations.** *Riverbank* (warm, default), *Night River* (dark) and *Stone* (neutral sans-serif), switchable in one click.
- **WooCommerce ready.** Header mini cart and account icon appear automatically when the store is active. Product grids, badges, buttons and notices follow the design tokens.
- **Fast by default.** Zero front-end JavaScript from the theme, self-hosted fonts, fluid typography and spacing.
- **Accessible.** Visible focus states, `prefers-reduced-motion` support and semantic landmarks.

## Live demo

The demo runs a real WordPress site **in your browser** with [WordPress Playground](https://wordpress.org/playground/): WooCommerce, demo products and journal posts are set up automatically. Log in with `admin` / `password` to explore the Site Editor.

[**▶ Open the live demo**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/zebicninoslav/drina-theme/main/playground/blueprint.json)

## Installation

1. Download the [latest ZIP](https://github.com/zebicninoslav/drina-theme/archive/refs/heads/main.zip).
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**.
3. Activate **Drina**. Optionally install WooCommerce.

## Structure

```
drina/
├── theme.json          # Design tokens: colours, type, spacing, element & block styles
├── style.css           # Theme header + the few rules theme.json can't express
├── functions.php       # Supports, block styles, pattern categories
├── templates/          # front-page, index, single, page, archive, search, 404
├── parts/              # header, footer
├── patterns/           # Block patterns (translation-ready)
├── styles/             # Style variations: Night River, Stone
├── assets/             # Fonts, illustrations, block & WooCommerce CSS
└── playground/         # Blueprint + demo content for the live demo
```

## Design tokens

| Token | Riverbank | Night River | Stone |
|---|---|---|---|
| Base | `#F5F2EB` | `#101713` | `#FAFAF8` |
| Contrast | `#16201B` | `#EEF0EA` | `#1A1C1E` |
| Primary | `#1E4A3C` | `#9CC7AE` | `#1A1C1E` |
| Accent | `#B5603A` | `#E08A5C` | `#3E6A8A` |
| Headings | Lora | Lora | Inter |

## Requirements

WordPress 6.6+ · PHP 7.4+ · WooCommerce (optional)

## License

GPLv2 or later. Fonts (Inter, Lora) are licensed under the SIL Open Font License 1.1. Illustrations are original and GPL-licensed.

---

Made by [Ninoslav Zebic](https://zebicninoslav.github.io/), a WordPress developer from Serbia.

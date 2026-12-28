# FetchPriority Featured Image

[![GitHub release (latest by date)](https://img.shields.io/github/v/release/gunjanjaswal/FetchPriority-Featured-Image?style=flat-square)](https://github.com/gunjanjaswal/FetchPriority-Featured-Image/releases)
[![GitHub stars](https://img.shields.io/github/stars/gunjanjaswal/FetchPriority-Featured-Image?style=flat-square)](https://github.com/gunjanjaswal/FetchPriority-Featured-Image/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/gunjanjaswal/FetchPriority-Featured-Image?style=flat-square)](https://github.com/gunjanjaswal/FetchPriority-Featured-Image/network/members)
[![License](https://img.shields.io/github/license/gunjanjaswal/FetchPriority-Featured-Image?style=flat-square)](https://github.com/gunjanjaswal/FetchPriority-Featured-Image/blob/main/LICENSE)
[![Version](https://img.shields.io/badge/version-1.7.3-blue?style=flat-square)](https://wordpress.org/plugins/fetchpriority-featured-image/)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-21759B?style=flat-square&logo=wordpress&logoColor=white)](https://wordpress.org/plugins/fetchpriority-featured-image/)
[![Tested up to](https://img.shields.io/badge/Tested%20up%20to-7.2-21759B?style=flat-square)](https://wordpress.org/plugins/fetchpriority-featured-image/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)

A lightweight WordPress plugin that automatically adds the `fetchpriority="high"` attribute to featured images to improve page loading performance and Core Web Vitals scores.

## Description

FetchPriority Featured Image helps improve your website's performance by adding the `fetchpriority="high"` attribute to the image that matters most on each page. It measures the real Largest Contentful Paint (LCP) element from your visitors, learns it per template, and prioritizes that exact element. When it has nothing learned yet, it falls back to the featured image. This tells browsers to load the hero first, which can improve your LCP scores and overall user experience.

### Key Features

* **Self-learning LCP:** a tiny PerformanceObserver beacon measures the real Largest Contentful Paint element from your visitors and auto-prioritizes it per template, instead of guessing
* **Per-post hero image:** a FetchPriority box on the post edit screen lets you pick the hero for one post, or turn the plugin off for that post. Those posts are left out of per-template learning
* **Visual LCP picker:** click your hero element on the front end (admin bar, "Pick LCP element") to lock it in as a manual override per template
* **Per-template modes:** Auto, Learned-only, Manual-only or Off for every template the plugin has seen
* **CSS `background-image` hero support:** preloads the measured background image, a blind spot for most performance plugins. Video poster and `<picture>` heroes work too
* **Text-LCP web-font preload:** when the largest element is a heading or paragraph, learns the web font it used (self-hosted or Google Fonts) and preloads it
* **Cross-origin CDN preconnect:** opens an early connection to the exact host serving your hero image or font, with a `dns-prefetch` fallback
* **WooCommerce:** prioritizes the main image in the single-product gallery (shop and product-category pages are covered by the archive rules)
* **Core Web Vitals before/after report** from the Chrome UX Report (real-world LCP, INP and CLS), plus a one-click **PageSpeed Insights** audit. Both are also on a dashboard widget
* **Oversized-LCP detection** and a **slowest-templates** list built from real-user LCP timing
* `loading="eager"` on the LCP image and `loading="lazy"` below the fold, so native lazy-loading never delays the hero
* Automatically adds `fetchpriority="high"` to the hero / featured image
* Optional `fetchpriority="low"` for below-fold images, a paired complement that tells the browser to defer non-critical loads
* `<link rel="preload" as="image">` for the hero image on singular pages, the strongest LCP signal
* **AVIF / WebP detection:** when a sibling `.avif` / `.webp` file exists on disk, extra `<link rel="preload" type="image/avif|image/webp">` tags are emitted so browsers pick the supported modern format automatically. Works with ShortPixel, Imagify, Optimole, and similar conversion plugins.
* **Theme presets:** auto-detects Astra, GeneratePress, Kadence, Divi, and Hello Elementor and excludes their site-logo / header-image classes so the priority budget hits the real hero
* **Avatar / Gravatar exclusion:** never tags images with class `avatar` / `gravatar` or hosted on `gravatar.com`
* **Settings import/export** with a reset-to-defaults button, and **WP-CLI** commands (`wp fpfi lcp list`, `wp fpfi lcp reset`, `wp fpfi settings-export/import/reset`) for managing many sites
* **Translation-ready:** ships a full `.pot` template for localisation into any language
* Tabbed settings page (Settings → FetchPriority: Smart LCP / Targeting / Preload / Diagnostics) for learning, per-context toggles, first-N control, preload, and exclusions
* Admin-bar debug badge showing how many images were tagged on the current page (total + how many got `high`)
* Compatible with most WordPress themes including **Divi**, **Elementor**, **Astra**, **GeneratePress**, **Kadence**, and any theme using standard `the_post_thumbnail()` / `wp_get_attachment_image()`

### Settings (Settings → FetchPriority)

| Tab | Setting | Default | Description |
|-----|---------|---------|-------------|
| Smart LCP | Learn real LCP | ✅ | Measure the real LCP element per template and prioritize it |
| Smart LCP | Sample rate | `20`% | Share of page views that load the measurement script |
| Smart LCP | Background-image preload | ✅ | Preload CSS background heroes |
| Smart LCP | Loading optimization | ✅ | `loading="eager"` on the LCP image, `lazy` below the fold |
| Targeting | Single posts & pages | ✅ | Tag featured image on singular requests |
| Targeting | Blog home | ✅ | Tag top images on the blog index |
| Targeting | Archives | ✅ | Tag top images on category/tag/author/CPT archives |
| Targeting | Search results | ✅ | Tag top images on search results |
| Targeting | First N posts on archives | `1` | How many top posts in a loop get `fetchpriority="high"` (1-20) |
| Targeting | WooCommerce | ✅ | Prioritize the main product gallery image (shown when WooCommerce is active) |
| Targeting | `fetchpriority="low"` below the fold | ❌ | After the hero / first-N, tag remaining images with `low` |
| Targeting | Skip avatars | ✅ | Don't tag images with class `avatar`/`gravatar` or `gravatar.com` src |
| Targeting | Theme preset | `auto` | Astra / GeneratePress / Kadence / Divi / Hello Elementor / Generic |
| Preload | Preload featured image | ✅ | Emit `<link rel="preload" as="image" fetchpriority="high">` on singular pages |
| Preload | Modern format preload | ✅ | Also preload AVIF / WebP sibling files when present |
| Preload | Preload text-LCP font | ✅ | Preload the web font used by a text LCP element |
| Preload | CDN preconnect | ✅ | `preconnect` + `dns-prefetch` for a cross-origin hero image or font host |
| Diagnostics | CrUX / PSI API key | empty | Google API key for the Core Web Vitals report and PageSpeed audit |
| Diagnostics | Admin-bar badge | ❌ | Front-end badge with tagged-image counts (manage_options only) |

### Per-post hero image

Open a post in the editor and find the **FetchPriority** box. Click **Choose image** to pick a hero from the media library. That image gets `fetchpriority="high"` and a preload on that post, ahead of the learned or template target. Tick **Turn off FetchPriority on this post** to leave a post alone entirely. Posts with their own hero, or turned off, are left out of per-template learning. Leave the box empty and the post behaves as before.

### AVIF / WebP detection

The plugin probes two sibling file patterns on disk for the featured image:

| Pattern | Example |
|---------|---------|
| Extension replaced | `uploads/2026/05/hero.jpg` → checks `hero.avif`, `hero.webp` |
| Extension appended | `uploads/2026/05/hero.jpg` → checks `hero.jpg.avif`, `hero.jpg.webp` |

When a variant is found, an additional `<link rel="preload" type="image/avif">` or `<link rel="preload" type="image/webp">` is emitted ahead of the original. Modern browsers download whichever type they support; older browsers ignore the unsupported `type` and fall back to the original. No `Accept` header sniffing required.

You can override resolution with the `fpfi_modern_format_variants` filter:

```php
add_filter( 'fpfi_modern_format_variants', function ( $variants, $attachment_id ) {
    // Force a CDN-hosted AVIF for a specific attachment
    $variants['image/avif'] = 'https://cdn.example.com/hero-' . $attachment_id . '.avif';
    return $variants;
}, 10, 2 );
```

### Theme presets

| Preset | Extra excluded classes |
|--------|------------------------|
| Astra | `ast-custom-logo`, `ast-builder-logo`, `astra-logo-svg` |
| GeneratePress | `header-image`, `site-logo` |
| Kadence | `kadence-header-logo`, `site-branding-icon` |
| Divi | `et_pb_image_logo`, `et-logo` |
| Hello Elementor | `elementor-logo-item` |
| All presets | `site-logo`, `custom-logo` (always), `avatar`, `gravatar` (when avatar exclusion is on) |

Extend the list with the `fpfi_excluded_classes` filter:

```php
add_filter( 'fpfi_excluded_classes', function ( $classes, $preset ) {
    $classes[] = 'my-theme-icon';
    return $classes;
}, 10, 2 );
```

### Below-fold low priority

When enabled, the plugin tracks the per-request priority budget:

- **Singular page:** the first image gets `high`; every subsequent image gets `low`.
- **Archive / home / search:** posts inside the first-N window get `high`; posts past that window get `low`.

This is the recommended pairing for `fetchpriority="high"`. `high` alone shifts the hero up, but `low` on below-fold images also frees bandwidth for it.

## Installation

### From GitHub

1. Download the latest release from the [GitHub repository](https://github.com/gunjanjaswal/FetchPriority-Featured-Image/releases)
2. Upload the plugin folder to the `/wp-content/plugins/` directory of your WordPress installation
3. Activate 'FetchPriority Featured Image' from your Plugins page

### Manual Installation

1. Clone the repository: `git clone https://github.com/gunjanjaswal/FetchPriority-Featured-Image.git`
2. Upload the `fetchpriority-featured-image` folder to the `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress

## Frequently Asked Questions

### Does this plugin modify my images?

No, this plugin only adds an HTML attribute to the image tag. It doesn't modify your actual image files or database entries.

### Will this work with my theme?

Yes! This plugin works with any theme that uses WordPress's standard featured image functions. It also includes specific support for popular page builders like Divi and Elementor that use custom image rendering methods.

### Do I need to configure anything?

No, the plugin ships with sensible defaults. Install and activate. Optional fine-tuning is available under **Settings → FetchPriority** (Smart LCP, Targeting, Preload and Diagnostics tabs). The Core Web Vitals report and PageSpeed audit need a free Google API key.

### How can I verify it's working?

You can view the HTML source of your pages and look for `fetchpriority="high"` in the featured image HTML.

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Created by [Gunjan Jaswal](https://www.gunjanjaswal.me)

- Email: [hello@gunjanjaswal.me](mailto:hello@gunjanjaswal.me)
- GitHub: [github.com/gunjanjaswal](https://github.com/gunjanjaswal)
- WordPress.org: [wordpress.org/plugins/fetchpriority-featured-image](https://wordpress.org/plugins/fetchpriority-featured-image/)
- Ko-fi: [ko-fi.com/gunjanjaswal](https://ko-fi.com/gunjanjaswal)

## Technical Details

### How It Works

The plugin uses multiple WordPress filters to ensure broad compatibility:

1. **`post_thumbnail_html`** - Catches featured images rendered via `the_post_thumbnail()`
2. **`wp_get_attachment_image_attributes`** - Catches images rendered via `wp_get_attachment_image()` (used by Divi and other page builders)
3. **`the_content`** - Fallback filter to catch any remaining images in post content

It applies the `fetchpriority="high"` attribute only to:

- The hero picked for a single post in its FetchPriority box, if there is one
- The LCP element learned from real visitors (or picked manually) for the current template
- Otherwise, the featured image on single posts and pages
- The featured images of the first N posts on archive pages, blog home, and search results (1 by default)

This targeted approach ensures that only the most important images get the high priority treatment, which is in line with best practices for using the `fetchpriority` attribute.

### Code Example

```php
function fpfi_add_fetchpriority_to_featured_image( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
    if ( fpfi_html_has_excluded_class( $html ) || fpfi_html_is_gravatar( $html ) ) {
        return $html;
    }
    if ( strpos( $html, 'fetchpriority=' ) !== false ) {
        return $html;
    }

    // Measured/manual LCP wins: force high regardless of budget.
    if ( fpfi_context_enabled() && ( fpfi_lcp_matches_id( $post_thumbnail_id ) || fpfi_lcp_matches_html( $html ) ) ) {
        $priority = 'high';
    } else {
        $priority = fpfi_decide_priority();  // 'high' | 'low' | null
    }
    if ( $priority === null ) {
        return $html;
    }

    $html = str_replace( '<img ', '<img fetchpriority="' . esc_attr( $priority ) . '" ', $html );
    $html = fpfi_apply_loading_optim( $html, $priority );
    fpfi_record_priority_applied( $priority );

    return $html;
}
```

`fpfi_decide_priority()` is the shared decision point. It reads saved settings, the in-request main-loop post index (advanced via the `the_post` action), and the in-request "high budget" counter, so every filter (`post_thumbnail_html`, `wp_get_attachment_image_attributes`, `the_content`) and the preload tag spend the same budget on a single page load.

## Contributing

Contributions are welcome! Feel free to:

1. Fork the repository
2. Create a feature branch: `git checkout -b my-new-feature`
3. Commit your changes: `git commit -am 'Add some feature'`
4. Push to the branch: `git push origin my-new-feature`
5. Submit a pull request

## Support

If you find this plugin useful, consider [supporting on Ko-fi](https://ko-fi.com/gunjanjaswal) to back the development.

## Changelog

### Version 1.7.3

- Fix: the featured image of one popular post is no longer preloaded on your other posts. Each post goes back to its own featured image.

### Version 1.7.2
- Moved the "Tested up to" value out of the main plugin file. It now lives only in readme.txt, as WordPress.org requires. No feature changes.

### Version 1.7.1
- Security: the visitor LCP beacon now only accepts template names the site actually uses and caps how many it stores, so the saved data can no longer grow without limit.
- Security: learned LCP targets must be real image (or font) files on your site, so beacon reports can no longer make the plugin preload arbitrary pages for every visitor.

### Version 1.7.0
- NEW: FetchPriority box on the post edit screen. Pick a hero image from the media library for that one post and it gets fetchpriority="high" and a preload there, ahead of the learned or template target. Useful when a single post has a different hero than the rest of its template.
- NEW: A "Turn off FetchPriority on this post" checkbox in the same box, for posts where you don't want the plugin to touch anything.
- Posts with their own hero, or turned off, are left out of per-template learning, so they don't skew the target for the rest of the template. Posts where you leave the box empty behave exactly as before.

### Version 1.6.1
- Tested and confirmed compatible with WordPress 7.1.4.

### Version 1.6.0
- NEW: Dashboard widget. The Core Web Vitals snapshot and the one-click PageSpeed audit are now available right on your WordPress dashboard, so you can measure without opening the settings screen. Admins only; it reuses your saved API key and the existing results.

### Version 1.5.4
- FIX: Core Web Vitals and PageSpeed requests now send your site URL as the referer, so a Google API key restricted to your domain (HTTP-referrer restriction) is accepted. Previously these server-side calls carried no referer and Google blocked them with "Requests from referer <empty> are blocked".
- IMPROVED: When a PageSpeed request made with your key fails, the plugin now reports that key error (for example a referrer or "API not enabled" problem) instead of the misleading shared-quota message from its keyless fallback.

### Version 1.5.3
- FIX: The settings toggles showed a hard outline ring after you clicked them (Chrome treats a toggle click as keyboard focus), which looked like the control was stuck or broken. Replaced it with a soft focus glow.
- FIX: The Export / Import buttons rendered their icon dropped into the bottom-left corner instead of next to the label. They now use a flex layout so the icon and text stay centered together.

### Version 1.5.2
- IMPROVED: Redesigned the settings toggle switches. Larger, with a shadowed knob, a smooth slide animation, a cleaner off state, and a proper keyboard focus ring. Purely visual; no settings or behaviour changed.

### Version 1.5.1
- FIX: The "Measure Core Web Vitals" and "Run PageSpeed audit" buttons (plus "Clear learned data" and the new import/reset controls) did nothing when clicked. The admin script bound its click handlers before the page had finished loading, so they never attached. Wrapped the script so it runs after the DOM is ready.
- IMPROVED: PageSpeed audit now falls back to a keyless request if your Google API key is rejected. Handy when the key was created only for the Chrome UX Report and doesn't have the PageSpeed Insights API enabled.
- IMPROVED: CrUX and PageSpeed errors now show up in the panel itself instead of a small status line, so a "no field data for this origin" message (common on lower-traffic sites) is actually visible.

### Version 1.5.0
- NEW: WooCommerce support. The main image in the single-product gallery now gets prioritised as the hero. Shop and product-category pages were already covered by the archive rules; this fills the one gap, since the gallery builds its own markup. Toggle it under Targeting (shown only when WooCommerce is active).
- NEW: Text-LCP font preload. On the many pages where the largest element is a heading or paragraph rather than an image, the plugin now learns which web font that text used and preloads it. Works with self-hosted fonts and Google Fonts, per template, from the same real-visitor measurements.
- NEW: CDN preconnect. When your hero image or font lives on another host (an image CDN, Google Fonts), the plugin opens the connection early with `<link rel="preconnect">` plus a `dns-prefetch` fallback, matched to the exact cross-origin host. Same-origin heroes emit nothing.
- NEW: Backup & migrate. Export your settings to a JSON file and import them on another site. Great for rolling one tuned configuration across a fleet. Learned data and your API key stay per-site and are kept out of the file. There's also a "Reset to defaults" button.
- NEW: WP-CLI. `wp fpfi lcp list`, `wp fpfi lcp reset`, and `wp fpfi settings-export/import/reset` for reading learned data and scripting deployments.
- Full translation template (.pot) shipped so the plugin can be localised into any language via translate.wordpress.org or a tool like Poedit.
- Friendlier template labels for WooCommerce (Product pages, Shop, Product categories) in the learning tables.

### Version 1.4.0
- NEW: Self-learning LCP. A lightweight PerformanceObserver beacon reports the real Largest Contentful Paint element per template; once enough samples are collected the plugin auto-preloads and tags that exact image with `fetchpriority="high"`.
- NEW: CSS `background-image` hero support. Preloads the measured/manual background image, a blind spot for most performance plugins.
- NEW: Visual LCP picker. Open the front-end admin bar, click "Pick LCP element", click your hero, done. Saved as a manual override per template.
- NEW: Core Web Vitals before/after report. Connect a free Chrome UX Report (CrUX) API key to see real-world LCP, INP, and CLS, with a saved baseline to measure improvement.
- NEW: Per-template control table. Auto / Learned-only / Manual-only / Off for every template the plugin has seen.
- NEW: PageSpeed audit. Run Google Lighthouse on any URL from the admin; see the performance score, LCP, page weight, image-saving opportunities, and Google's own detected LCP element to confirm correct targeting.
- NEW: Oversized-LCP detection. Compares the measured LCP image's real pixels against its displayed size and warns when you're serving wasted bytes, with a recommended width.
- NEW: Loading optimization. Forces `loading="eager"` on the LCP image and `loading="lazy"` on below-fold images so native lazy-loading never delays your hero.
- NEW: Slowest-templates leaderboard. Measured real-user LCP per template, sorted slowest first, as a built-in to-do list.
- Video poster and `<picture>` heroes are supported as LCP targets via the learned/manual preload.
- Configurable sampling rate for the measurement script to keep front-end overhead minimal.
- Learned/manual targets supersede the featured-image guess for both preload and the `fetchpriority` tag.
- Redesigned settings screen, tabbed (Smart LCP / Targeting / Preload / Diagnostics), card-based, flat interface with toggle controls and a sticky save bar.
- Post-update notice highlighting what's new (shown to upgrading sites, not fresh installs).

### Version 1.3.0
- Added Settings page under Settings → FetchPriority (Contexts / Preload / Below-fold / Exclusions / Theme preset / Debug).
- Added per-context toggles: Single posts & pages, Blog home, Archives, Search results.
- Added "First N posts on archives" setting (1–20), previously hardcoded to first post only.
- Added optional `<link rel="preload" as="image" fetchpriority="high">` for the featured image on singular pages (strongest LCP signal).
- Added AVIF / WebP detection, when a sibling modern-format file exists on disk, additional `<link rel="preload" type="image/avif|webp">` tags are emitted; browsers pick the supported variant automatically.
- Added `fetchpriority="low"` for below-fold images (opt-in) as a paired complement to the hero `high` tag.
- Added theme presets (Astra / GeneratePress / Kadence / Divi / Hello Elementor) with auto-detection, excludes theme logo & header classes so the priority budget hits the real hero.
- Added Avatar / Gravatar exclusion to keep author avatars from consuming the priority budget.
- Added admin-bar debug badge showing total tagged + how many were tagged `high`.
- Added Settings link to plugin action links on the Plugins screen.
- Content filter rewritten to use a `preg_replace_callback` walk so the high/low budget is honored across all images in the content, not only the first.
- Cleaner reset logic on each request via `template_redirect`.
- Author display name updated to "Gunjan Jaswal".

### Version 1.2.1
- Updated "Tested up to" to WordPress 7.0.
- Updated donation link to Ko-fi (https://ko-fi.com/gunjanjaswal).
- Removed extraneous GITHUB_DESCRIPTION.md from plugin root for WordPress.org compliance.

### Version 1.2.0
- Added support for Divi theme and Elementor page builder
- Implemented `wp_get_attachment_image_attributes` filter for broader compatibility
- Added content filter fallback to catch custom image implementations
- Improved image detection across different theme rendering methods
- Enhanced compatibility with themes that bypass standard WordPress image functions

### Version 1.1.0
- Updated for WordPress 6.9 compatibility
- Improved security with nonce verification for AJAX calls
- Updated minimum PHP requirement to 7.4
- Enhanced code quality and WordPress coding standards compliance
- Added proper input sanitization and escaping
- Aligns with WordPress 6.9's frontend performance improvements

### Version 1.0.0
- Initial release

## License

This project is licensed under the GPL v2 or later - see the [LICENSE](LICENSE) file for details.

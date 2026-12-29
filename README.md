<div align="center">

# 🏗️ Landing Builder Pro

**Professional landing page builder for WordPress: 14 conversion-focused blocks, 5 ready-made niche templates, a visual block editor, lead capture with GoHighLevel CRM sync, and built-in SEO — all in one license-protected plugin.**

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Version](https://img.shields.io/badge/Version-1.0.0-brightgreen)](CHANGELOG)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-blue)](LICENSE)

[Features](#-features) · [Block Reference](#-block-reference) · [Lead Capture](#-lead-capture--crm) · [Installation](#-installation) · [Developer Reference](#-developer-reference) · [FAQ](#-faq)

</div>

---

## 📖 Overview

**Landing Builder Pro** lets marketing agencies and business owners ship high-converting landing pages without touching code. Pick a niche template, rearrange blocks in a visual editor, connect your CRM and analytics — and publish to a clean `/landing/` URL with full SEO control.

Every lead captured by a form or the built-in budget calculator is **stored locally** and forwarded to **GoHighLevel** through a webhook, so your sales pipeline updates the moment a visitor converts.

## ✨ Features

- **Custom post type `lbp_landing`** — dedicated admin area, REST-ready (`show_in_rest`), clean `/landing/` permalink, page-level capabilities.
- **14 conversion blocks** across six categories (header, content, forms, social, CTA, footer) — from a video-background hero with stats to a multi-step budget calculator.
- **5 pre-built niche templates** — Lawyers, Architecture, Dental Clinic, Nutritionist, Home Renovations — importable as complete JSON configurations.
- **Visual block editor** — add, delete, reorder blocks and preview live, all through AJAX (no page reloads).
- **Rich field system** — text, textarea, WYSIWYG, select, image (Media Library), color picker, range slider, checkbox, number, icon picker, nested repeaters and groups.
- **Lead capture & CRM sync** — form submissions are sanitized, saved to a dedicated `lbp_leads` table, and pushed to GoHighLevel with automatic field mapping.
- **Analytics stack** — per-landing GA4, Google Tag Manager, and Meta (Facebook) Pixel injection.
- **Built-in SEO manager** — meta title/description/keywords, Open Graph, Twitter cards, canonical URL, robots directives, and JSON-LD schema (LocalBusiness by default).
- **WhatsApp floating button** — one block adds a configurable click-to-chat button with tooltip and custom pre-filled message.
- **License system** — LemonSqueezy-backed activation with 7-day revalidation and Pro-feature gating.
- **Translation-ready** — full `landing-builder-pro` text domain with `load_plugin_textdomain`.

## 🧱 Block Reference

| Block | Category | What it renders |
|-------|----------|-----------------|
| **Hero** | header | Badge, H1 with highlighted word, subtitle, image/video/color background with overlay, dual CTAs, stats repeater, scroll indicator |
| **Why Us** | content | Up to 6 feature cards with icons, 2–4 column grid |
| **Process** | content | Step-by-step timeline (up to 10 steps) |
| **Gallery** | content | Masonry project gallery with category filters, sizes, tags |
| **Services** | content | Service cards with feature lists, badges, featured highlight |
| **Calculator** | forms | Multi-step quote calculator: option cards, sliders, quality levels, contact step, live budget preview, trust badges |
| **Testimonials** | social | Client slider with avatars, star ratings, auto-slide interval |
| **CTA** | cta | Call-to-action section with gradient/color/image background |
| **FAQ** | content | Accordion with WYSIWYG answers |
| **Team** | content | Member grid with photo, role, bio, LinkedIn/Twitter |
| **Coverage** | content | Service-area map embed + zone list |
| **Contact** | forms | Fully configurable form (text, email, phone, textarea, select), required flags, success message |
| **Footer** | footer | Logo, description, 7 social platforms, menu columns, contact info, legal links, copyright |
| **WhatsApp Button** | cta | Floating button with phone number, default message, tooltip, position |

## 🎨 Templates

Five production-ready starting points ship in `/templates`:

| Template | Niche |
|----------|-------|
| `abogados` | Law firm |
| `arquitectura` | Architecture studio |
| `clinica-dental` | Dental clinic |
| `nutricionista` | Nutritionist |
| `reformas-integrales` | Home renovation company |

Each template is a JSON config that pre-fills blocks, copy, and styles — import it from the editor and customize from there.

## 🎯 Lead Capture & CRM

### Flow

```
Form/Calculator submit
      │  AJAX: lbp_submit_form (nonce + sanitize)
      ▼
┌─────────────────────┐     ┌──────────────────────────────┐
│ Save to lbp_leads   │     │ GoHighLevel webhook (if      │
│ table (IP, UA, JSON)│────►│ enabled) with field mapping  │
└─────────────────────┘     └──────────────────────────────┘
      │                                │
      ▼                                ▼
 fire lbp_form_submitted        Mark lead sent_to_ghl = 1
```

### GoHighLevel field mapping

| Landing form field | GHL payload key |
|--------------------|-----------------|
| `name` / `nombre` / `first_name` | `full_name` / `first_name` |
| `last_name` | `last_name` |
| `email` / `correo` | `email` |
| `phone` / `telefono` / `tel` | `phone` |
| `mensaje` / `message` | `message` |
| `zone` / `zona` | `city` |
| Calculator: `reformType`, `size`, `quality`, `budget_min`, `budget_max` | `custom_*` custom fields |

Unknown fields are forwarded as `custom_<key>` automatically. A **webhook test** button pings your endpoint before you go live.

### Local lead storage

Table `{prefix}lbp_leads` (created on activation):

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint | PK |
| `landing_id` | bigint | Source landing |
| `lead_data` | longtext | JSON of sanitized fields |
| `ip_address` | varchar | Client IP (X-Forwarded-For aware) |
| `user_agent` | varchar | Browser string |
| `created_at` | datetime | Site-timezone timestamp |
| `sent_to_ghl` | tinyint | 0/1 delivery flag |

Leads are browsable in **Landing Builder → Leads**.

## 📊 Analytics & SEO

Per-landing integration flags (stored in `_lbp_integrations`):

| Integration | Keys |
|-------------|------|
| GA4 | `ga4_enabled`, `ga4_measurement_id` |
| Google Tag Manager | `gtm_enabled`, `gtm_container_id` |
| Meta Pixel | `pixel_enabled`, `pixel_id` |
| WhatsApp | `whatsapp_enabled`, `whatsapp_number`, `whatsapp_message` |
| GoHighLevel | `ghl_enabled`, `ghl_webhook_url` |

SEO fields (`_lbp_seo`): `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `twitter_card`, `schema_type` (default `LocalBusiness`), `canonical_url`, `robots_index`, `robots_follow` — rendered in `wp_head` by the SEO manager.

## 📦 Requirements

| Requirement | Version |
|-------------|---------|
| WordPress | 5.8 or newer |
| PHP | 7.4 or newer |
| MySQL | 5.6+ (InnoDB) for the leads table |
| GoHighLevel webhook URL | Optional — for CRM sync |
| LemonSqueezy license key | For Pro features |

## 🚀 Installation

1. Upload the `landing-builder-pro` folder to `wp-content/plugins/` (or upload the zip via **Plugins → Add New**).
2. Activate the plugin — the `lbp_leads` table and default options are created automatically.
3. Open **Landing Builder** in the admin sidebar and activate your license (**License** tab).
4. Create a new landing from a template or a blank canvas.
5. Arrange blocks, configure SEO and integrations per landing, then **Publish**. Pages live at `/landing/your-slug/`.

## 🔑 License & Pro Features

- Activation, validation, and deactivation go through the **LemonSqueezy v1 API** (`licenses/activate`, `licenses/validate`, `licenses/deactivate`).
- Validation results are cached locally and re-checked every **7 days**; instance name is derived from the site host.
- State is stored in the `lbp_license` option (`key`, `valid`, `email`, `expires_at`, `last_check`, `instance_id`).
- Pro features are gated behind `LBP_License::can_use_pro_features()`.
- **Dev bypass:** define `LBP_DEV_MODE` as `true` while `WP_DEBUG` is on to unlock everything in development.

## 👨‍💻 Developer Reference

### File structure

```
landing-builder-pro/
├── landing-builder-pro.php        # Bootstrap, singleton, hooks, form handler
├── uninstall.php                  # Cleanup on deletion
├── admin/
│   ├── class-admin.php            # Menu, assets, AJAX handlers
│   ├── css/ js/                   # Editor UI
│   └── views/                     # dashboard · editor · leads · license · new-landing · templates
├── includes/
│   ├── class-activator.php        # DB table creation
│   ├── class-deactivator.php
│   ├── class-post-type.php        # CPT + meta registration + accessors
│   ├── class-block-manager.php    # 14 block definitions + field schema
│   ├── class-seo-manager.php      # wp_head meta/schema rendering
│   ├── class-license.php          # LemonSqueezy client
│   └── integrations/              # gohighlevel · analytics · whatsapp
├── public/
│   ├── class-renderer.php         # Block rendering engine
│   ├── blocks/                    # 13 block renderers
│   ├── css/ js/                   # Front-end assets
│   └── templates/landing.php      # Single-landing template override
└── templates/                     # 5 niche JSON templates
```

### AJAX endpoints (all nonce-protected)

| Action | Access | Purpose |
|--------|--------|---------|
| `lbp_save_landing` | edit | Persist blocks/SEO/integrations |
| `lbp_get_landing` | edit | Fetch landing config for the editor |
| `lbp_delete_block` | edit | Remove a block |
| `lbp_reorder_blocks` | edit | Persist new block order |
| `lbp_get_preview` | edit | Live preview HTML |
| `lbp_activate_license` | manage | LemonSqueezy activation |
| `lbp_import_template` | edit | Import a niche template JSON |
| `lbp_submit_form` | **public** | Lead submission (logged-in + visitors) |

### Post meta keys

`_lbp_blocks` · `_lbp_seo` · `_lbp_integrations` · `_lbp_custom_styles` · `_lbp_template` — all `show_in_rest` with `edit_posts` auth callbacks.

### Hooks

| Type | Name |
|------|------|
| Action | `lbp_form_submitted` — fires with `($landing_id, $sanitized_data)` after every successful submission |
| Filter | `single_template` — swaps in the landing renderer for `lbp_landing` |
| Constants | `LBP_VERSION`, `LBP_PLUGIN_FILE`, `LBP_PLUGIN_DIR`, `LBP_PLUGIN_URL`, `LBP_PLUGIN_BASENAME` |

## 🔐 Security notes

- Public form endpoint verifies `lbp_public_nonce` and sanitizes every field (`sanitize_key` + `sanitize_text_field`).
- Admin AJAX handlers require appropriate capabilities; meta fields enforce `edit_posts` via `auth_callback`.
- Webhook calls use `wp_remote_post` with timeouts and log failures to `debug.log` under `WP_DEBUG`.
- Client IP resolution checks `HTTP_CLIENT_IP` → `HTTP_X_FORWARDED_FOR` → `REMOTE_ADDR` in order.

## ❓ FAQ

**Where are my leads?**
**Landing Builder → Leads**. They're also pushed to GoHighLevel in real time when the webhook is configured.

**Does the calculator work without GoHighLevel?**
Yes — leads are always saved locally; the webhook is an optional forwarding step.

**Can I use my own theme?**
Yes. Landings render through the plugin's own template with scoped CSS/JS, so they look identical on any theme.

**What happens if my license expires?**
Pro features are gated by `can_use_pro_features()`; content you already published keeps working.

**How do I add a custom block?**
Register it with `LBP_Block_Manager::register_block()` (type, fields schema, category) and add a matching renderer in `public/blocks/`.

## 📝 Changelog

### 1.0.0
- Initial release: CPT + visual editor, 14 blocks, 5 niche templates, lead capture with GoHighLevel sync, GA4/GTM/Pixel analytics, SEO manager with schema, WhatsApp button, LemonSqueezy licensing.

## 📄 License

Released under the **GPL-2.0-or-later** license.

## 👤 Author

**Esteban Selvaggi** — [github.com/selvaggiesteban](https://github.com/selvaggiesteban)

Bug reports and feature requests are welcome via [GitHub Issues](https://github.com/selvaggiesteban/WordPress_Page_Builder/issues).

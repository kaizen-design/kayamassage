# Kaya Massage Therapy — WordPress Theme

Custom WordPress theme for [Kaya Massage Therapy](https://www.kayamassage.com).  
Built with plain PHP templates, ACF Pro for content management, and a single compiled CSS file.

---

## Requirements

| Requirement | Version |
|---|---|
| WordPress | 6.4+ |
| PHP | 8.1+ |
| [Advanced Custom Fields PRO](https://www.advancedcustomfields.com/) | 6.x |

No build step, no npm, no Webpack. Drop the folder into `wp-content/themes/` and go.

---

## Installation

1. **Upload the theme**  
   Copy the `kaya-massage` folder into `wp-content/themes/`.

2. **Activate**  
   Go to *Appearance → Themes* and activate **Kaya Massage Therapy**.

3. **Install ACF Pro**  
   Install and activate the [Advanced Custom Fields PRO](https://www.advancedcustomfields.com/) plugin.  
   ACF field groups sync automatically from the `acf-json/` folder on first load — no manual import needed.

4. **Create pages and assign templates**

   | Page title | Slug | Template to assign |
   |---|---|---|
   | Home | `/` | *Home* (set as static front page) |
   | Services | `services` | *Services* |
   | About | `about` | *About* |
   | Contact | `contact` | *Contact* |
   | Appointments | `appointments` | *Appointments* |
   | Blog | `blog` | *Blog* |

   Assign templates via *Page → Page Attributes → Template*.

5. **Set the front page**  
   Go to *Settings → Reading* → set *A static page* and choose **Home**.

6. **Assign the navigation menu**  
   Go to *Appearance → Menus*, create a menu with the six pages above, and assign it to the **Primary Navigation** location.

7. **Fill in Site Settings**  
   Go to **Site Settings** (top-level admin menu item added by ACF).  
   Fill in every field — these populate the nav, footer, and contact details across all pages.

---

## File Structure

```
kaya-massage/
├── style.css                  # Theme declaration (no design CSS here)
├── functions.php              # Setup, enqueues, ACF options, helpers, AJAX handler
├── header.php                 # WP entry point → loads partials/header.php
├── footer.php                 # WP entry point → loads partials/footer.php
├── front-page.php             # WP entry point → loads page-templates/front-page.php
├── page.php                   # Dispatcher — routes to correct page template
├── single.php                 # Single blog post
│
├── partials/
│   ├── header.php             # Nav markup (ACF options: phone, logo, appointments URL)
│   ├── footer.php             # Footer markup (ACF options: email, address, logo)
│   └── contact-form.php      # Reusable AJAX contact form (used on Home + Contact)
│
├── page-templates/
│   ├── front-page.php         # Homepage — hero, therapies, schedule widget, philosophy, social, contact
│   ├── page-services.php      # Services list (ACF repeater or Services CPT fallback)
│   ├── page-about.php         # About — lead, body, modalities list, portrait photo
│   ├── page-contact.php       # Contact — info columns + form
│   ├── page-appointments.php  # Appointments — packages table + booking widget
│   └── page-blog.php          # Blog archive — WP_Query post grid with pagination
│
├── inc/
│   └── nav-walker.php         # Custom Walker_Nav_Menu + fallback function
│
├── assets/
│   ├── css/
│   │   └── main.css           # All design styles (fonts, layout, components, responsive)
│   └── js/
│       └── main.js            # Mobile nav, scroll reveal, AJAX contact form
│
└── acf-json/
    ├── group_kaya_options.json      # Site Settings options page fields
    ├── group_kaya_home.json         # Homepage fields
    ├── group_kaya_services.json     # Services page fields
    ├── group_kaya_about.json        # About page fields
    ├── group_kaya_contact.json      # Contact page fields
    ├── group_kaya_appointments.json # Appointments page fields
    ├── group_kaya_blog.json         # Blog page fields
    └── group_kaya_service_cpt.json  # kaya_service CPT fields
```

---

## ACF Fields Reference

### Site Settings *(options page — global)*

| Field | Key | Notes |
|---|---|---|
| Phone Number | `phone` | Shown in nav + footer. Format: `(857) 347-1454` |
| Email Address | `email` | Shown in footer + contact page |
| Business Address | `address` | Multi-line text, shown in footer + contact |
| Scheduling Manager Name | `scheduler_name` | Label shown next to phone, e.g. *Scheduling Manager Volha* |
| Instagram URL | `instagram_url` | Full URL for the Follow on Instagram button |
| Acuity Embed URL | `acuity_embed_url` | Paste from Acuity → *Scheduling Page* → *Embed*. Leave blank to show the static widget mockup. |
| Nav Logo Image | `site_logo` | Image shown in the nav bar. Falls back to site name text. |
| Footer Logo Image | `footer_logo` | Displayed at 273 px wide in the footer centre column. |

> All options are retrieved with `get_kaya_option( 'key', 'fallback' )` defined in `functions.php`.

---

### Homepage fields *(page template: Home)*

| Field | Key | Type |
|---|---|---|
| Hero Image | `hero_image` | Image |
| Hero Heading | `hero_heading` | Text (HTML `<br>` allowed) |
| Therapies Section Heading | `therapies_heading` | Text |
| Therapies | `therapies` | Repeater → image, title, link, text |
| Schedule Section Heading | `schedule_heading` | Text |
| Schedule Note 1 & 2 | `schedule_note_1/2` | Text |
| Philosophy Image | `philosophy_image` | Image |
| Philosophy Heading | `philosophy_heading` | Text |
| Philosophy Body | `philosophy_body` | WYSIWYG |
| Philosophy Quote | `philosophy_quote` | Textarea |
| Quote Attribution | `philosophy_cite` | Text |
| Social Heading | `social_heading` | Text |
| Social Photo Left/Right | `social_photo_1/2` | Image |
| Contact Section Heading | `contact_heading` | Text |
| Contact Section Intro | `contact_intro` | Textarea |

**Therapies fallback:** if the `therapies` repeater is empty, the homepage automatically queries the **Services CPT** (`kaya_service`) ordered by *Menu Order*. Use this to manage therapies as proper posts instead of repeater rows.

---

### Services page *(page template: Services)*

| Field | Key | Type |
|---|---|---|
| Page Title | `page_hero_title` | Text |
| Page Subtitle | `page_hero_subtitle` | Text |
| Services | `services_list` | Repeater → anchor ID, title, WYSIWYG description |

**Services CPT fallback:** if `services_list` is empty, the template renders all `kaya_service` posts ordered by Menu Order, using `the_content()` for each.

---

### About page *(page template: About)*

| Field | Key | Type |
|---|---|---|
| Page Title | `page_hero_title` | Text |
| Lead Paragraph | `about_lead` | Textarea |
| Body Content | `about_body` | WYSIWYG |
| Modalities Heading | `about_modalities_heading` | Text |
| Modalities | `about_modalities` | Repeater → title, description |
| Closing Paragraph | `about_closing` | Textarea |
| Portrait Photo | `about_image` | Image |

---

### Contact page *(page template: Contact)*

| Field | Key | Type |
|---|---|---|
| Page Title | `page_hero_title` | Text |
| Page Subtitle | `page_hero_subtitle` | Text |
| Intro Text | `contact_intro` | Textarea |
| Studio Photo | `contact_photo` | Image |

Contact details (email, phone, address) come from **Site Settings**, not the page.

---

### Appointments page *(page template: Appointments)*

| Field | Key | Type |
|---|---|---|
| Page Heading | `appt_heading` | Text |
| Packages | `appt_packages` | Repeater → label, discount, price |
| Packages Tagline | `appt_tagline` | Textarea |
| Studio Photo | `appt_photo` | Image |

**Booking widget:** the right column renders a live `<iframe>` when `acuity_embed_url` is set in Site Settings, otherwise shows the static mockup list. No code changes needed — just paste the URL.

---

### Blog page *(page template: Blog)*

| Field | Key | Type |
|---|---|---|
| Page Title | `page_hero_title` | Text |
| Page Subtitle | `page_hero_subtitle` | Text |

Posts are standard WordPress posts. Set featured images and excerpts on each post.

---

### Services CPT (`kaya_service`)

| Field | Key | Type |
|---|---|---|
| Short Description | `service_short_description` | Textarea |

Used as the card body text on the homepage when the `therapies` repeater is empty. The post title becomes the card heading, and the featured image becomes the card photo.

---

## Contact Form

The contact form (`partials/contact-form.php`) submits via `fetch()` to WordPress AJAX (`wp_ajax_kaya_contact`). On success, the form resets and a confirmation message appears inline.

The submitted message is emailed to the address in **Site Settings → Email**. To integrate a CRM or third-party service, extend `kaya_handle_contact()` in `functions.php`.

---

## Navigation

Assign a menu to the **Primary Navigation** location in *Appearance → Menus*. The active page link is highlighted automatically via `Walker_Nav_Menu`.

If no menu is assigned, `kaya_nav_fallback()` renders hardcoded links to the six core pages by slug.

---

## Acuity Scheduling Integration

The booking widget appears in two places:
- **Homepage** — right column of the Schedule section
- **Appointments page** — right column

Both call the same `kaya_booking_widget()` helper in `functions.php`.

**To go live:**
1. Log in to Acuity Scheduling
2. Go to *Business Settings → Scheduling Page → Embed on your website*
3. Copy the `src` URL from the `<iframe>` code
4. Paste it into *Site Settings → Acuity Embed URL*

The static mockup widget is replaced automatically — no template edits needed.

---

## Fonts

| Role | Family |
|---|---|
| Headings, logo, hero | Marcellus (Google Fonts) |
| Body, nav links, forms | PT Serif (Google Fonts) |

Loaded via `wp_enqueue_style()` in `functions.php`. To swap fonts, change the Google Fonts URL and the `--font-heading` / `--font-body` CSS variables at the top of `assets/css/main.css`.

---

## Colours

All colours are CSS custom properties at the top of `assets/css/main.css`:

```css
--bg:        #e0e0db   /* warm gray-beige — global background */
--navy:      #0e2a46   /* dark navy — all buttons */
--text-dark: #2a2829   /* near-black — headings, labels */
--text-body: #3d3d3c   /* dark gray — body copy */
--text-muted:#666663   /* medium gray — captions, metadata */
```

---

## Image Sizes

Three custom sizes are registered:

| Name | Dimensions | Crop |
|---|---|---|
| `kaya-square` | 800 × 800 | Yes |
| `kaya-portrait` | 800 × 1000 | Yes |
| `kaya-landscape` | 1200 × 800 | Yes |

Run [Regenerate Thumbnails](https://wordpress.org/plugins/regenerate-thumbnails/) after first activation if you upload images before activating the theme.

---

## Extending the Theme

**Adding a new page template:**
1. Create `page-templates/page-yourname.php` with `/* Template Name: Your Name */` at the top
2. Add it to the `$map` array in `page.php`
3. Register an ACF field group pointing at that template slug in `acf-json/`

**Adding global options fields:**
1. Edit `acf-json/group_kaya_options.json` — add a field object with a unique `key` and `name`
2. Reload any WP admin page to trigger ACF sync
3. Retrieve with `get_kaya_option( 'your_field_name', 'fallback' )`

---

## Changelog

### 1.0.0
- Initial release
- Pages: Home, Services, About, Contact, Appointments, Blog, Single Post
- ACF field groups for all pages + global options
- Acuity Scheduling embed integration
- AJAX contact form with WordPress email handler
- `kaya_service` custom post type
- Fully responsive at 1280px / 1024px / 640px breakpoints

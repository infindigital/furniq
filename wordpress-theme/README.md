# Furniq Fusion – WordPress theme

Version 2: a redesign of furniqfusion.com as a normal WordPress theme, with warm full-width
photography, serif headings and a shop built around enquiries. The logo is unchanged. Products come from **WooCommerce**, blog posts are normal WordPress
**Posts**, and every text, image, button and link can be changed in
**Appearance → Customize**. Elementor is **not** needed.

`furniq-fusion.zip` in this folder is the ready-to-upload theme.

## Install

1. **Plugins → Add New** → install and activate **WooCommerce** (free).
2. **Appearance → Themes → Add New → Upload Theme** → choose `furniq-fusion.zip` → **Install** → **Activate**.

   When the theme is activated it creates (or reuses) the Home, About, Blog, FAQ and
   Contact pages, sets Home as the front page and Blog as the posts page, and builds the
   header menu (Home, About, Shop, Blog, FAQ, Contact). Nothing existing is deleted.
3. **Optional – start with the original 147 products:** the dashboard shows a
   *Furniq Fusion* notice with a **Download products file** button. Then go to
   **Products → Import**, upload that file, click **Continue** and **Run the importer**.
   Product photos are downloaded from furniqfusion.com, so that site must still be
   online while you import.
4. **Settings → Permalinks** → choose **Post name** → **Save** (gives `/shop/`, `/about/` … URLs).

## Switching your existing furniqfusion.com site to this theme

Your products, categories, posts, pages, media and orders stay exactly as they are –
the theme never adds, changes or deletes products (the "Download products file" notice
only appears on a site with no products at all).

1. **Back up the site first** (your host's backup or a plugin like UpdraftPlus).
2. Upload and activate the theme. Your existing Home, About, Blog, FAQ and Contact
   pages are reused and shown in the Furniq design; the Blog page starts listing your
   posts. WooCommerce stays as it is.
3. Check the site, then you can deactivate **Elementor, Pro Elements, ElementsKit and
   Happy Addons** – the theme contains everything it needs from them. (Keep them if you
   use them for other pages.) Deactivating does not delete anything.
4. Analytics plugins (Site Kit, MonsterInsights, Meta Pixel…) keep working unchanged.

**Coming from version 1 of this theme:** upload the new zip and choose *Replace current
with uploaded*. Texts, links and contact details changed in the Customizer carry over;
settings for parts that no longer exist (second hero slide, line icons on the category
cards, 01–04 numbers, the material list on product pages) are ignored.

## Before going live

- **Address:** the old site showed a sample address (“42 Puffin Street, Puffinville”) and a
  map of London. Both are gone. Fill in *Customize → Furniq: Contact page → Address* and the
  address and a map of it appear on the Contact page.
- **X and LinkedIn** icons are hidden until you add their links in *Contact & social*.

## Analytics

**Appearance → Customize → Furniq: Analytics & tracking**

- **Google Analytics 4 Measurement ID** (G-XXXXXXXXXX). Leave it empty if a plugin
  such as Site Kit already adds Google Analytics, so visits are not counted twice.
- **Code in &lt;head&gt; / before &lt;/body&gt;** – paste Google Tag Manager, Meta Pixel,
  Microsoft Clarity, Search Console verification tags, etc.
- Automatic events: `generate_lead` (with the product name) when any form is sent and
  `whatsapp_click` when a WhatsApp button is clicked – mark `generate_lead` as a *key
  event* in Google Analytics to count enquiries.

## Add a product

**Products → Add New**

| Original page element      | Where you set it in WooCommerce                          |
|----------------------------|-----------------------------------------------------------|
| Product name (big heading) | Product name                                              |
| Text under the name        | *Product short description* (box under the main editor; if empty, the main description is used) |
| Main photo                 | *Product image* (right column)                            |
| Extra photos / thumbnails  | *Product gallery* (right column)                          |
| Categories / Tags          | *Product categories* / *Product tags* (right column)      |
| Shown on the home page     | Click the ☆ star in **Products → All Products** to make it *featured* |

Prices are optional. With no price customers send an enquiry;
with a price **Add to cart** appears as well and the cart/checkout work.

The **Enquire Now** button opens the enquiry popup with the product name filled in.
**Whatsapp Us** goes to the link set in *Customize → Furniq: Contact & social*.

The home page "Shop by Category" cards link to the product categories with the slugs
`cot`, `wardrobe`, `chair`, `fusion`, `blinds-and-curtains`, `sofa`, `dining-table`
and `glass-work`. Card texts and photos are editable in the Customizer.

## Add a blog post

**Posts → Add New** – write the title and content and set a **Featured image**.
The post appears as a card on the Blog page (image, date, title, short excerpt,
"Read More") and opens in the same banner + content design. Post categories, tags,
search results and comments work too.

## Change texts, images and links

**Appearance → Customize** has one panel per page:

- **Furniq: Home page / About page / Blog page / FAQ page / Contact page / Shop page /
  Single product page** – one section per page section, every heading, paragraph, button
  text and link, counter number and image.
- **Furniq: Header / Footer / Enquiry popup**.
- **Furniq: Contact & social** – phone, emails, WhatsApp number and message, Facebook,
  Instagram, X and LinkedIn links, and where form enquiries are sent.
- **Site Identity → Logo** – replaces the logo in the header.
- **Menus → Main menu (header)** – the header links (dropdown sub-items are supported).

Leaving a field empty brings back the default text or image.

## Forms

The contact, FAQ and enquiry popup forms are emailed to the site admin (or the address
in *Contact & social*) and also saved in **Tools → Furniq enquiries** with name, email,
phone and product in separate columns. **Download CSV** there exports all of them
(opens in Excel / Google Sheets, or import it into Mailchimp etc.). Nothing is lost if
the host's email isn't set up, but an SMTP plugin (e.g. WP Mail SMTP) is recommended
for reliable email.

Developers can pass each submission elsewhere (e.g. a newsletter list) with the
`furniq_form_submitted` action: `add_action( 'furniq_form_submitted', function ( $fields ) { … } );`

## For developers

Plain PHP templates, one stylesheet and one small script, no build step:

- `inc/fields.php` – every editable text/image with its default. Add a line there and print
  it with `furniq_e( 'id' )` or `furniq_img( 'id' )`; the Customizer control is automatic.
- `front-page.php`, `parts/`, `woocommerce/` – the pages.
- `assets/css/theme.css`, `assets/js/theme.js`.
- Fonts (Newsreader, DM Sans) are served from the theme under the SIL Open Font License.

```bash
bash tools/build_zip.sh               # re-creates wordpress-theme/furniq-fusion.zip
python3 tools/export_products_csv.py  # re-exports demo/furniq-products.csv from the live site
```

# Furniq Fusion

The Furniq Fusion furniture website in its dark bronze and gold design, as a static site and as a WordPress theme. Both come from the same templates.

- `design/templates/` page templates (texts, sections)
- `assets/` CSS, JavaScript, fonts and images used by both versions
- `wordpress-theme/furniq-fusion/demo/furniq-products.csv` the products
- `tools/build_site.py` writes the static pages, the theme and its zip file
- `wp-content/`, `wp-includes/` files saved from the previous site. The build reads the original product photos from `wp-content/uploads`; the rest is no longer used.

After changing a template, a product or a style:

```bash
python3 tools/build_site.py
```

Do not edit the `index.html` pages directly, the build overwrites them.

## Run locally

```bash
python3 -m http.server 8000
```

Then open http://localhost:8000/

## Notes

- In the static site the forms open WhatsApp with the message filled in. The WordPress theme saves and emails them.
- The heart and bag lists are kept in the visitor's browser.
- Products whose photo is not in the repository show "Photo on request".

## WordPress theme

`wordpress-theme/furniq-fusion.zip` is the same design as an editable WordPress theme
(products via WooCommerce, blog via Posts, all texts and images in Appearance → Customize).
See [wordpress-theme/README.md](wordpress-theme/README.md) for install and usage.

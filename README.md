# garyofcinema.blog — Custom Site Code

Custom code and configuration for [garyofcinema.blog](https://garyofcinema.blog) — a WordPress site built on the Astra theme with WooCommerce.

---

## Files

### `functions-custom.php`
All custom PHP snippets added to the Astra theme's `functions.php`.

To apply: copy the contents into **Appearance > Theme File Editor > functions.php** (before the closing `?>` if present).

Contains:
- **$3 Online Ordering Fee** — `woocommerce_cart_calculate_fees` hook that adds $3 to every cart order
- **Header/Nav CSS Fix** — shrinks oversized logo, tightens header padding, styles nav links
- **Print Queue Nonce** (legacy/commented out) — originally used before switching to `wp.apiFetch`

### `print-queue-page.js`
JavaScript for the Print Queue admin page (WordPress page ID: 2992, slug `/print-queue/`).

Embedded as a Custom HTML block in Gutenberg. Uses `wp.apiFetch` to:
- List orders by status (processing / completed)
- Mark orders as complete with a single button click

### `woocommerce-shipping-setup.md`
Instructions for the WooCommerce shipping zone configuration:
- **Local Pickup** = $0 (in-person, no shipping fee)
- **Flat Rate** = your price (set in WC settings)

---

## Pricing Structure

| Item | Price |
|------|-------|
| Deck box (Commander Vault) — base | $4.00 |
| Online ordering fee | +$3.00 |
| Shipping (if customer wants it) | +flat rate (you set) |
| Local pickup | FREE |
| **Online order total (before shipping)** | **$7.00** |

---

## Pages

| Page | ID | URL |
|------|----|-----|
| Home | 8 | `/home/` |
| My Work | 2979 | `/my-work/` |
| Shop | 2983 | `/shop/` |
| Print Queue | 2992 | `/print-queue/` |

---

## WooCommerce Products

| Product | ID | Price |
|---------|----|-------|
| Standard Deck Box | 2988 | $4.00 |
| Double Deck Box | 2989 | $4.00 |
| Commander Vault | 2990 | $4.00 |

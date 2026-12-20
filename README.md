# Saffron Table - restaurant ordering platform (demo project)

**Saffron Table is a fictional restaurant.** This is a full-stack Laravel project built to show what a complete
restaurant ordering website can do. All names, logos, photos, menu items, addresses, phone numbers and e-mail
addresses are invented. The images are generated illustrations.

## What is inside

**Customer website**
- Home page with hero slider, trending dishes, locations, banners, FAQ
- Menu with categories, search, ratings and reviews
- Cart, checkout (cash on delivery, pickup or manual online payment with a transaction ID)
- Customer accounts, order history and live order status
- Table reservations with e-mail / WhatsApp / SMS confirmation helpers
- Contact form with spam protection (honeypot + rate limits)
- **Saffron Sweets** - a second shop with its own cart and checkout
- SEO basics: meta descriptions, sitemap.xml, robots.txt

**Staff panels**
- Admin dashboard: menu, categories, locations, orders, reservations, messages, staff, settings
- Website editor: change texts, logo, slides, banners, FAQs and extra content blocks without code
- Kitchen display (PIN login), order desk and delivery control with late-order tracking

**Look and feel**
- Saffron colour theme, scroll animations, 3D tilt cards, a 3D hero plate scene, falling petals,
  animated buttons and a scroll progress bar. All motion is plain CSS/JS in
  `public/assets/saffron-fx.css` and `public/assets/saffron-fx.js`, and it switches off automatically for
  visitors who ask their device for reduced motion.

## Run it locally (XAMPP on Windows)

1. Copy the folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\saffron-table`).
2. Copy your existing `vendor` folder into it, or run `composer install` inside the folder.
3. Copy `.env.example` to `.env`, then run `php artisan key:generate`.
4. Create a MySQL database called `saffron_table` and put its details in `.env`.
5. Make sure the base tables (items, categories, orders, users ... from your existing database) exist,
   then import `database/saffron_table_demo_data.sql` to load the demo menu, sweets, slides and FAQs.
   Back up your database first: the file replaces menu, category, location and settings rows.
6. Open `http://localhost/saffron-table/public` (or run `php artisan serve`).
7. Admin panel: `/admin/login`. Use the admin account you already have. If you use a default
   password, change it straight away.

## Optional settings (`.env`)

- `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` - enables "Sign in with Google". Never share or commit these.
- `MAIL_*` - real e-mail sending (the default `log` mailer only writes to `storage/logs`).

## Notes

- Built with Laravel (PHP) and MySQL.
- All artwork in `public/assets/img` and `public/uploads` was generated for this demo.
- Payment details on the manual payment page are placeholders.

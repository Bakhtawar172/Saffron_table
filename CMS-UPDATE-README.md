# Saffron Table: reservation notifications + admin website editor (feature notes)

## Install (2 minutes)
1. Make a backup copy of your project folder.
2. Extract this zip so the `saffron-table-laravel` folder merges with your existing one (choose **Replace files**).
   It does NOT touch `.env`, `vendor`, `public/uploads` or your database data.
3. Open the website once. The new tables/columns are created automatically (or run `database/cms_update.sql`).
4. Log in at `/admin/login` – the left menu now has a **WEBSITE EDITOR** section.

## 1. Reservation updates to the customer
* The booking form now has an optional **Email** field (filled automatically for logged-in customers).
* Customer books  -> customer gets "we received your request" email, restaurant gets a new-booking email.
* Admin presses **Confirm** or **Cancel** in Admin > Reservations -> the customer is emailed automatically.
* Beside each booking there are **WhatsApp** and **SMS** buttons with the message already written – press send.
* The page shows when/how the customer was told, plus a **Resend email** button.

### Make email really send (important)
Your `.env` has `MAIL_MAILER=log`, which only writes emails into `storage/logs/laravel.log`.
Change these lines in `.env` (Gmail example – use an *App Password*, not your normal password):

    MAIL_MAILER=smtp
    MAIL_HOST=smtp.gmail.com
    MAIL_PORT=587
    MAIL_SCHEME=null
    MAIL_USERNAME=yourrestaurant@gmail.com
    MAIL_PASSWORD=your-16-letter-app-password
    MAIL_FROM_ADDRESS="yourrestaurant@gmail.com"
    MAIL_FROM_NAME="Saffron Table"

Then run `php artisan config:clear`.

### Optional: fully automatic SMS / WhatsApp
Needs a paid Twilio account. Add to `.env`:

    TWILIO_SID=ACxxxxxxxx
    TWILIO_TOKEN=xxxxxxxx
    TWILIO_SMS_FROM=+1xxxxxxxxxx
    TWILIO_WHATSAPP_FROM=+14155238886

Without these the one-click WhatsApp/SMS buttons are used.

## 2. Admin can change the website
Left menu > WEBSITE EDITOR:
* **Slideshow** – add / edit / delete slides (image, title, text, button, order, show/hide). Appears at the top of the home page.
* **Text Blocks** – add any text with a visual editor (bold, italic, colours, titles, lists, links, centre). Choose the page
  (home, menu, locations, reserve, contact) and the position, delete it any time.
* **Home Banners** – the two big banners (Sweets, Catering) – add, change or delete.
* **FAQ** – add / edit / delete questions.
* **Page Texts & Logo** – logo, headings, button labels, story text (`**bold**` works), announcement bar, reservation page
  text, contact details, social links, footer text.
* Existing pages (Menu Items, Categories, Locations, Sweets, Settings) work as before.

Everything is saved in the database and shows on the website immediately.

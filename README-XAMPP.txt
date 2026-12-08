FOOTPRINTS THROUGH TIME — WEBSITE SETUP
========================================

CONTENTS
- Five responsive pages: Home, About, Documentary Library, Presenter, Contact
- Shared responsive navigation and footer
- Cinematic black, antique-gold and ivory visual identity
- Documentary category filters
- Editable episode data file
- PHP pages and contact form handler
- Mobile navigation and basic accessibility support

INSTALL IN XAMPP
1. Extract the folder "footprints-through-time".
2. Copy the entire folder into:
   C:\xampp\htdocs\
3. Start Apache from the XAMPP Control Panel.
4. Open:
   http://localhost/footprints-through-time/

EMAIL / CONTACT FORM SETUP
The form posts to contact-submit.php and sends to:
hello@footprintsthroughtime.com

Important: PHP mail() does not automatically send email from a fresh XAMPP install.
You must configure an SMTP/sendmail service in php.ini (and sendmail.ini if using
the bundled sendmail utility), or use a production hosting provider's SMTP service.
For better deliverability, use an authenticated SMTP account and a maintained
mail library such as PHPMailer. Do not put SMTP passwords in public files.

Before launch:
- Verify that hello@footprintsthroughtime.com exists and can receive mail.
- Configure SPF, DKIM and DMARC for the domain with your email provider.
- Test the contact form from the live hosting environment.
- Add spam protection (e.g. a honeypot or CAPTCHA) before public launch.

ADD YOUTUBE CHANNEL
1. Open js/episodes.js.
2. Add your channel URL to the YouTube channel link in the footer after it is known.
3. Replace each episode's youtubeUrl value with its full YouTube video URL.
4. Update episode title, description, category and thumbnail as required.

ADD / EDIT EPISODES
Edit the array in js/episodes.js.
Allowed category values:
- history
- culture
- craft
- innovation

Replace the sample episode thumbnails with approved episode images.
The current sample cards are placeholders and do not represent published videos.

PRESENTER PROFILE
The presenter page currently uses a generic portrait placeholder.
Replace it with an approved photograph of Jannak R. Madaan and update the short
biography when approved wording is available.

IMAGES AND FONTS
The current design loads sample photography from Unsplash and fonts from Google Fonts.
An internet connection is required for those remote assets. For fully self-hosted
operation, download licensed image assets and font files and update the paths in
css/style.css and the HTML files.

DOMAIN LAUNCH CHECKLIST
- Point the domain DNS to your hosting provider.
- Upload the website folder contents to the hosting public directory.
- Enable HTTPS / SSL.
- Configure the contact form's SMTP service.
- Add the real YouTube channel and episode URLs.
- Replace all sample images and verify image usage rights.
- Test all pages on mobile and desktop.

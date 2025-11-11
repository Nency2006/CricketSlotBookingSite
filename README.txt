Playhouse - CricBuddy-style Box Cricket Demo

1. Place this 'playhouse_full' folder in your webserver root (eg. C:\xampp\htdocs\ or /Applications/MAMP/htdocs/).
2. Create DB:
   - Open phpMyAdmin or MySQL client and import sql/playhouse_full.sql
     (this creates sample admin: admin@playhouse.com / Admin@123 and sample venues)
3. Edit db.php if your MySQL credentials differ.
4. Ensure 'uploads' folder is writable by the webserver.
5. Visit: http://localhost/playhouse_full/index.php

Notes:
- Admin login uses same login page: admin@playhouse.com / Admin@123
- Change admin password after login via DB or add a profile page.
- For production: enable HTTPS, secure uploads, add CSRF tokens, sanitize file uploads.

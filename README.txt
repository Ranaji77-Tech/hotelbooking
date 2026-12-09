REGUS ROYAL - COMPLETE PROJECT

CONTENTS
- hotel2.html       : Public hotel homepage
- booking5.php      : Public room booking page
- conference.php    : Public hall booking page
- contact.php       : Public Contact Us page
- login.php         : Admin login
- roomadm.php       : Admin room management
- hallbooking.php   : Admin hall booking management
- contactus.php     : Admin contact message management
- addroom.php       : Admin add room
- addhall.php       : Admin add hall
- delete_room.php   : Admin delete room handler
- delete_hallbooking.php : Admin delete hall booking handler
- auth.php          : Protects admin pages
- logout.php        : Ends admin session
- hotel.sql         : Database export
- video1.mp4        : Homepage video

SETUP
1. Copy all project files into one folder inside XAMPP htdocs.
2. Start Apache and MySQL.
3. Import hotel.sql using phpMyAdmin.
4. Check that the database name is `hotel`. The PHP files connect to `hotel`.
5. Open hotel2.html for the public website.
6. Open login.php for the admin panel.

ADMIN LOGIN
ID: admin
Password: Admin@123

PUBLIC PAGES
Room booking, hall booking, and Contact Us are public pages. They do not require admin login.

ADMIN PAGES
Admin management pages require a successful login. Use logout.php to end the session.

NOTE
The public page navigation uses these filenames: hotel2.html, booking5.php,
conference.php, and contact.php. Keep these filenames unchanged.

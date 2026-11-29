SMART CANTEEN - XAMPP SETUP

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP
- VS Code or another code editor

INSTALL
1. Extract the Smart-Canteen folder into:
   D:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin: http://localhost/phpmyadmin/
4. Select the SQL tab and import/run database/smart_canteen.sql.
   If you already created the same tables, do not run the SQL a second time because sample food rows may be duplicated.
5. Check config/database.php. Default XAMPP settings are:
   host localhost, user root, empty password, database smart_canteen.
6. Open:
   http://localhost/Smart-Canteen/

ADMIN ACCOUNT
1. Register a normal account at:
   http://localhost/Smart-Canteen/register.php
2. In phpMyAdmin, open smart_canteen -> SQL and run this query using the same email:
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
3. Log out and log in again. The account will open the Admin dashboard.
   Use this only for your own local development account.

STUDENT FLOW
- Register / login
- Browse menu
- Add items to cart
- Select pickup time
- Place order using cash on pickup
- Track order in My Orders

ADMIN FLOW
- Log in with an account whose role is admin
- Open Manage food to add items and switch availability
- Open Manage orders to update order status

IMPORTANT
- This is a local educational MVP, not a production deployment.
- Before public deployment, configure HTTPS, secure database credentials, backups,
  server-side rate limiting, stricter admin provisioning, logging and privacy controls.
- Delete test-db.php and check-db.php from older attempts if they are still in your project.

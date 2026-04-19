# GIKUNDIRO Hotel Website

## Files Included
- `index.html` - Home page
- `about.html` - About Us page
- `menu.html` - Menu page with HTML table
- `gallery.html` - Gallery with clickable food images
- `order.php` - Online order form saving to database
- `contact.php` - Contact form saving to database
- `login.php` - Login form to view orders and messages
- `logout.php` - Logout link to end session
- `db.php` - MySQL connection settings
- `styles.css` - Website styling
- `script.js` - Simple form validation and year update
- `hotel_db.sql` - SQL database and table creation script

## Database Setup
1. Open phpMyAdmin or MySQL command line.
2. Import or execute `hotel_db.sql`.
3. The script creates `hotel_db` with tables:
   - `users`
   - `orders`
   - `contacts`
4. The admin account is created automatically with:
   - Username: `admin`
   - Password: `hotel123`

## Running the Site
1. Place the project folder into your WAMP `www` directory.
2. Open a browser and visit `http://localhost/PROJECT 3/index.html`.
3. Use the `Order` page to submit customer orders.
4. Use the `Contact Us` page to send messages.
5. Use the `Login` page to view submitted orders and contact messages.

## Notes
- Make sure WAMP is running and MySQL is available.
- If your MySQL root password is not empty, update `db.php` accordingly.

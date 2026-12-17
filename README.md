
PROJECT: E-Commerce Store (PHP + MySQL + Bootstrap)
STATUS: In Progress
```text
=====================================================
FOLDER STRUCTURE
=====================================================

ecommerce-project/
│
├── admin/
│   ├── form/
│   │   ├── login.php
│   │   ├── login1.php
│   │   └── logout.php
│   │
│   ├── product/
│   │   ├── index.php
│   │   ├── insert.php
│   │   ├── Config.php
│   │   └── Uploadimage/
│   │       ├── laptop.jpg
│   │       ├── mobile.jpg
│   │       └── bag.jpg
│   │
│   └── mystore.php
│
├── user/
│   ├── header.php
│   ├── index.php
│   ├── Config.php
│   └── eshop.png
│
├── style.css
└── README.md

=====================================================
FILE DETAILS
=====================================================
```
admin/form/login.php
- Admin login form (HTML + Bootstrap 5)
- Fields: username, password
- Submits to login1.php

admin/form/login1.php
- Connects to MySQL database "ecommerce"
- Checks username/password against "admin" table
- On success: sets $_SESSION['admin'], alerts, redirects to ../mystore.php
- On failure: alerts "invalid Username/password", redirects back to login.php

admin/form/logout.php
- Starts session, destroys it, redirects to login.php

admin/mystore.php
- Admin dashboard (session-protected)
- Shows: "Hello, <admin name>", Logout link, UserPanel link
- Dashboard buttons: "Add Post" (→ product/index.php), "Users"
- Redirects to form/login.php if not logged in

admin/product/index.php
- Product upload form: Pname, Pprice, Pimage, Pages (category dropdown: Home/Laptop/Bag/Mobile)
- Submits to insert.php (multipart/form-data)
- Below form: table listing all products from tblproduct (Id, Name, Price, Image, Category, Delete)

admin/product/insert.php
- Receives POST data from product form
- Moves uploaded image to Uploadimage/ folder
- Inserts row into tblproduct (PName, PPrice, PImage, PCategory)

admin/product/Config.php
- DB connection: localhost / root / (empty password) / ecommerce

admin/product/Uploadimage/
- Stores uploaded product images (laptop.jpg, mobile.jpg, bag.jpg)

user/header.php
- User navbar: E-Shop logo (eshop.png), Home, Cart(0), Hello, Login, Admin link
- Category bar (red background): LAPTOP, MOBILES, BAG

user/index.php
- Includes header.php and Config.php
- Fetches all rows from tblproduct
- Displays each product as a Bootstrap card: image, name, price, quantity input, "Add to Cart" button
- Heading: "Home"

user/Config.php
- Same DB connection as admin/product/Config.php

user/eshop.png
- E-Shop logo image used in header

style.css
- Custom CSS: .tableHead { background: black; color: white; }
```text
=====================================================
DATABASE DETAILS
=====================================================
```
Database name: ecommerce

Table 1: admin
- username (VARCHAR) - admin login name
- userpassword (VARCHAR) - admin password (plaintext)

Table 2: tblproduct
- id (INT, PK, AUTO_INCREMENT) - product ID
- PName (VARCHAR) - product name
- PPrice (VARCHAR) - product price
- PImage (VARCHAR) - image path e.g. Uploadimage/laptop.jpg
- PCategory (VARCHAR) - Home / Laptop / Bag / Mobile
```text
=====================================================
APPLICATION FLOW
=====================================================
```
ADMIN FLOW:
login.php → login1.php → session set → mystore.php
mystore.php → product/index.php (upload + list products)
mystore.php → form/logout.php → login.php

USER FLOW:
user/index.php → includes header.php
              → includes Config.php
              → queries tblproduct
              → displays product cards
```text
=====================================================
TECH STACK
=====================================================
```
Backend: PHP (procedural, mysqli)
Database: MySQL (database: ecommerce)
Frontend: HTML5, Bootstrap 5.3.8 (CDN), Font Awesome 7.3.0 (CDN)
Server: XAMPP / WAMP (localhost)
Auth: PHP Sessions ($_SESSION['admin'])
File Upload: move_uploaded_file() → Uploadimage/
```text
=====================================================
PROJECT SUMMARY
=====================================================
```
A simple PHP + MySQL e-commerce project with:
- Admin authentication (login/logout via session)
- Admin dashboard to manage products
- Product upload with image, price, and category
- Product listing table in admin panel
- User storefront displaying products as cards
- Category navigation: Laptop, Mobiles, Bag
- Categories: Home, Laptop, Mobile, Bag

IN PROGRESS / PLACEHOLDERS:
- Add to Cart functionality
- Users page
- Category filtering (links are empty)
- Delete product button (column exists, no action)
- Admin link on user side points to ../admin/mystore.php
```text
=====================================================
SETUP STEPS
=====================================================
```
1. Install XAMPP/WAMP, start Apache + MySQL
2. Create database "ecommerce" in phpMyAdmin
3. Create tables "admin" and "tblproduct"
4. Place project folder inside htdocs/ (XAMPP) or www/ (WAMP)
5. Update DB credentials in both Config.php files if needed
6. Open http://localhost/ecommerce-project/admin/form/login.php
7. Login with admin credentials stored in admin table
8. Access storefront at http://localhost/ecommerce-project/user/index.php

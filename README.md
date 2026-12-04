# Product Management System
Web application for managing products built with plain PHP, MySQL and JavaScript.

## Demo video
[Youtube video](https://youtu.be/1aco15hMZ9M)

## Features
- **CRUD for products**: name, description, price, image, availability date and stock status
- **Image upload** with type validation (.png, .jpg, .jpeg)
- **Search** products by name
- **Server-side** pagination with adaptable items per page view
- **AJAX** for product listing, creation, update and deletion
- **Bulk-delete** by selecting multiple checkboxes on index page
- **Feedback notifications** for operations using PHP Sessions 
- **Server-side validation**
- **Responsive layout** (Flexbox and media queries)

## Tech stack
- PHP 8
- MySQL with PDO and prepared statements
- HTML, CSS and JS

## Instalation

1. **Clone the repository**
   ```bash
   git clone https://github.com/PetruGlt/ProductManagementSystem.git
   cd ProductManagementSystem
   ```
2. **Create the database**
   ```bash
   mysql -u root -p -e "CREATE DATABASE Product_management_system"
   mysql -u root -p Product_management_system < database.sql 
   ```
3. **Configure the db connection in `config.php`**
   ```bash
   'dbname' => 'Product_management_system',
   'username' => 'user',
   'password' => 'pass'
   ```
4. **Create the 'uploads' folder**
   ```bash
   mkdir -p public/uploads
   ```
5. **Start the PHP server** using `public/` as root
   ```bash
   php -S localhost:8000 -t public/
   ```

## Project structure

- Core/
   - Router.php: Maps (URL, HTTP method) to controller
   - Database.php: PDO wrapper (prepared statements)
   - Container.php: Service container
   - App.php: Gives access to the container
   - Validator.php: User input validation
- controllers/products/: One file per action
- views/
   - partials/: Reusable pieces such as head, nav, modals
   - products/: Pages
   - styles/: CSS
- public/
   - index.php: Front controller
   - scripts/: JS
   - uploads/: Images for products
- routes.php: All routes
- bootstrap.php: register the db in the container
- config.php: db credentials 



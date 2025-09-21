# E-Commerce Mini Store - Laravel 10

A **comprehensive e-commerce application** built with **Laravel 10**, featuring user authentication, product management, shopping cart functionality, and order processing.  
This project demonstrates a medium-level Laravel application suitable for showcasing in a CV or portfolio.

---

## 🔹 Features

### 🔐 Authentication & Authorization
- User registration and login using **Laravel Breeze**.
- Role-based access control (**Admin/User**).
- Protected admin routes with middleware.

### 🛍️ Product Management
- Complete **CRUD operations** for products and categories.
- Product images with file upload using `intervention/image`.
- Stock management with low-stock alerts.
- Product search and category filtering.

### 🛒 Shopping Cart
- Add/remove items from the cart.
- Quantity updates with stock validation.
- **Session-based** cart storage.
- Real-time cart count display in navbar.

### 💳 Checkout & Orders
- Secure checkout process with **simulated payment** (Credit Card / PayPal sandbox).
- Automatic **order number generation**.
- Stock updates after successful orders.
- Users can view **order history** and track status.

### 📊 Admin Dashboard
- Sales statistics and analytics.
- Order management with status updates.
- Product and category management.
- Low stock and out-of-stock alerts.

### 📱 User Experience
- Responsive **Bootstrap 5** design.
- Real-time notifications for cart and orders.
- Product catalog with **pagination**.
- Clean and intuitive UI for both users and admin.

---

## ⚙️ Installation & Setup

### Prerequisites
- **PHP 8.1+**
- **Composer**
- **Node.js & NPM**
- **MySQL** or **PostgreSQL** database

### Step 1: Create Laravel Project

```bash
composer create-project laravel/laravel ecommerce-store
cd ecommerce-store
Step 2: Install Dependencies


# Install Laravel Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# Install NPM dependencies
npm install && npm run build

# Install additional packages
composer require intervention/image
npm install bootstrap@5.3.0 @popperjs/core


Step 3: Environment Configuration
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_store
DB_USERNAME=your_username
DB_PASSWORD=your_password


Step 4: Database Setup
# Run migrations
php artisan migrate

# Seed the database
php artisan db:seed

# Create storage link for product images
php artisan storage:link


Step 5: Project File Structure
ecommerce-store/
│
├── app/
│   ├── Models/
│   │   ├── User.php (add role/admin functionality)
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── OrderController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_add_role_to_users_table.php
│   │   ├── 2024_01_01_000002_create_categories_table.php
│   │   ├── 2024_01_01_000003_create_products_table.php
│   │   ├── 2024_01_01_000004_create_orders_table.php
│   │   └── 2024_01_01_000005_create_order_items_table.php
│   └── seeders/
│
├── resources/
│   ├── views/
│   │   ├── layouts/app.blade.php
│   │   ├── auth/
│   │   ├── products/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   ├── cart/index.blade.php
│   │   ├── checkout/index.blade.php
│   │   ├── orders/index.blade.php
│   │   └── categories/index.blade.php
│
├── routes/
│   ├── web.php
│   └── api.php (optional)
└── composer.json / package.json
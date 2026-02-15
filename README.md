**WEBSITE LINK:** https://student.bicnepal.edu.np/~np02cs4a240020/inventory_stock_tracking_system/public/

**email:** shuvam@gmail.com
**password:** shuvam@123



# Inventory & Stock Tracking System

A complete inventory management system built with plain PHP, AJAX using XMLHttpRequest, and MVC architecture.

## Features

### 🔐 Authentication System
- User registration with email validation
- Secure login with password hashing
- Remember me functionality with secure cookies
- Session-based authentication
- Profile image upload with compression

### 📊 Dashboard
- Real-time product overview with pagination
- Advanced filtering by supplier, price range, and stock level
- Live search functionality
- Low stock alerts and notifications
- Responsive product grid layout

### 📦 Product Management
- Add, edit, and delete products
- SKU management with uniqueness validation
- Supplier association
- Stock quantity tracking
- Low stock threshold alerts
- Image upload with automatic compression (≤80KB)
- Price and inventory management

### 🏢 Supplier Management
- Add, edit, and delete suppliers
- Contact information management
- Email uniqueness validation
- Image upload support
- Supplier-product relationship tracking

### 🎨 User Interface
- Fully responsive design (mobile, tablet, desktop)
- Dark/Light theme toggle with cookie persistence
- Modern, clean interface
- Real-time form validation
- AJAX-powered interactions
- Loading indicators and success/error alerts

### 🔒 Security Features
- CSRF token protection on all forms
- SQL injection prevention with PDO prepared statements
- XSS protection with input sanitization
- Secure file upload with type and size validation
- HttpOnly cookies for session security
- Password hashing with PHP's password_hash()

## Technology Stack

- **Backend**: Pure PHP 8+ (No frameworks)
- **Database**: MySQL with PDO
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **AJAX**: XMLHttpRequest (No jQuery)
- **Architecture**: MVC Pattern
- **Image Processing**: PHP GD Library
- **Security**: PHP Sessions, CSRF Tokens, Prepared Statements

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache web server
- PHP GD extension enabled

### Database Setup

1. Create a MySQL database named `inventory_stock_tracking_system`

2. Create the required tables:

```sql
-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Suppliers table
CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    supplier_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    low_stock_threshold INT NOT NULL DEFAULT 10,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE RESTRICT
);
```

### Project Setup

1. Clone or download the project files to your web server directory

2. Update database configuration in `config/db.php`:
```php
private $host = 'localhost';
private $db_name = 'inventory_stock_tracking_system';
private $username = 'root';
private $password = '';
```

3. Create upload directories:
```bash
mkdir -p public/uploads/products
mkdir -p public/uploads/suppliers
mkdir -p public/uploads/users
chmod 755 public/uploads/products
chmod 755 public/uploads/suppliers
chmod 755 public/uploads/users
```

4. Access the application:
```
http://localhost/your-project-folder/public/index.php
```

## Project Structure

```
project-root/
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── SupplierController.php
│   │   └── DashboardController.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   └── Supplier.php
│   │
│   ├── views/
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── signup.php
│   │   ├── products/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── suppliers/
│   │   │   ├── index.php
│   │   │   ├── create.php
│   │   │   └── edit.php
│   │   ├── dashboard/
│   │   │   └── index.php
│   │   └── layouts/
│   │       ├── header.php
│   │       └── footer.php
│   │
│   └── helpers/
│       ├── csrf.php
│       ├── auth.php
│       └── image.php
│
├── routes/
│   └── web.php
│
├── public/
│   ├── index.php
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── js/
│   │       ├── app.js
│   │       ├── theme.js
│   │       ├── auth.js
│   │       ├── dashboard.js
│   │       ├── product-form.js
│   │       ├── products.js
│   │       ├── supplier-form.js
│   │       └── suppliers.js
│   │
│   └── uploads/
│       ├── products/
│       ├── suppliers/
│       └── users/
│
├── config/
│   └── db.php
│
├── logout.php
└── README.md
```

## Usage

### Getting Started

1. **Sign Up**: Create a new account with email and password
2. **Login**: Access the system with your credentials
3. **Add Suppliers**: Create supplier records before adding products
4. **Add Products**: Create products and associate them with suppliers
5. **Manage Inventory**: Update stock levels and monitor low stock alerts

### Key Features

#### Dashboard
- View all products with filtering and search
- Monitor low stock alerts
- Pagination for large inventories
- Real-time stock updates

#### Product Management
- Create products with images, pricing, and stock information
- Set low stock thresholds for automatic alerts
- Edit product details and update inventory
- Delete products (with confirmation)

#### Supplier Management
- Add supplier contact information
- Upload supplier logos/images
- Edit supplier details
- Delete suppliers (only if no associated products)

#### Theme Support
- Toggle between light and dark themes
- Theme preference saved in cookies
- Consistent theming across all pages

## API Endpoints

The system uses AJAX for dynamic interactions:

- `POST /public/index.php?route=auth/login-process` - User login
- `POST /public/index.php?route=auth/signup-process` - User registration
- `GET /public/index.php?route=dashboard&ajax=1` - Load products with filters
- `POST /public/index.php?route=products/store` - Create product
- `POST /public/index.php?route=products/update` - Update product
- `POST /public/index.php?route=products/delete` - Delete product
- `GET /public/index.php?route=products/low-stock` - Get low stock products
- `POST /public/index.php?route=suppliers/store` - Create supplier
- `POST /public/index.php?route=suppliers/update` - Update supplier
- `POST /public/index.php?route=suppliers/delete` - Delete supplier

## Security Considerations

- All forms include CSRF token validation
- Database queries use prepared statements
- File uploads are validated and compressed
- Sessions use HttpOnly cookies
- Input sanitization prevents XSS attacks
- Password hashing uses PHP's secure methods

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Contributing

This is a demonstration project built with pure PHP and vanilla JavaScript. No external dependencies or frameworks are used.

## License

This project is for educational and demonstration purposes.
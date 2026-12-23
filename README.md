# KasiKicks – Sneaker Marketplace

A PHP and MySQL-based e-commerce application developed to provide customers with an online sneaker shopping experience and administrators with product and order management functionality.

## About the Project

KasiKicks is a web-based sneaker marketplace that allows customers to browse available sneakers, create accounts, manage shopping carts and complete an order checkout process.

The application also includes an administrative dashboard through which administrators can manage products and view customer orders.

The project was developed to demonstrate practical skills in web development, server-side programming, database integration and e-commerce application functionality.

## Features

### Customer Functionality
- User registration and login.
- Browse available sneaker products.
- View product information and pricing.
- Add products to a shopping cart.
- Proceed through the checkout process.
- Proceed through a simulated checkout and payment process.
- Receive an order confirmation displaying the order number.

### Administrative Functionality
- Administrative dashboard.
- Add new products.
- Edit existing product information.
- Delete products.
- View customer orders.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Server-side application development |
| MySQL | Database management and storage |
| HTML5 | Webpage structure |
| CSS3 | Styling and presentation |
| JavaScript | Client-side functionality and validation |
| Bootstrap 5 | Responsive interface components |
| XAMPP | Local development environment |
| Git & GitHub | Version control and project hosting |

## Application Structure

The project is organised into several directories and PHP files, including:

- `admin/` – Administrative functionality.
- `css/` – Stylesheets and interface styling.
- `images/` – Product and website images.
- `includes/` – Shared application files, including database connectivity.
- `index.php` – Main application entry point.
- `login.php` – Customer authentication.
- `register.php` – Customer registration.
- `cart.php` – Shopping cart functionality.
- `checkout.php` – Order creation and checkout.
- `payment.php` – Simulated payment workflow.
- `order_success.php` – Order confirmation page.


## Installation and Setup

KasiKicks runs locally using XAMPP and MySQL.

### Prerequisites

- XAMPP
- PHP
- MySQL
- A web browser

### 1. Clone the Repository

```bash
git clone https://github.com/Tshegofatso-Chele/KasiKicks.git
```

### 2. Set Up the Project

Move the downloaded project folder into your XAMPP `htdocs` directory.

For example:

```text
C:\xampp\htdocs\KasiKicks
```

### 3. Configure MySQL

1. Open the XAMPP Control Panel.
2. Start Apache and MySQL.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `kasikicks`.
5. Select the `kasikicks` database.
6. Navigate to the **Import** tab.
7. Choose the `database/kasikicks.sql` file from the cloned project.
8. Click **Import** or **Go** to create the database tables.

**Database Configuration**

The application uses the following local database settings:

| Setting | Value |
|---|---|
| Host | localhost |
| Database | kasikicks |
| Username | root |
| Port | 3307 |
| Password | Empty (local development) |

These settings are configured in `includes/db.php`.

**Note:** Ensure MySQL is configured to use port `3307`, or update the database connection settings to match your local MySQL configuration.

### 4. Run the Application

Open your browser and navigate to:

```text
http://localhost/KasiKicks/
```

**Note:** Ensure MySQL is configured to use port `3307`, or update the database connection settings to match your local MySQL configuration.


**Note:** The database name, schema and connection credentials must match the project's actual database configuration.

## Payment Implementation

The application includes a simulated payment workflow for demonstration purposes.

Customers can enter payment-form details and submit the checkout form to trigger an order status update and confirmation.

The application does not currently integrate with a third-party payment processor or perform actual financial transactions.

## Current Limitations

- The application is designed for local execution and is not currently deployed.
- Payment processing is simulated rather than integrated with a real payment provider.
- Customers cannot currently access a dedicated order history page.
- Order item persistence and inventory updates require further verification and improvement.

## Future Improvements

- Integrate a secure third-party payment provider.
- Implement customer order history and order tracking.
- Strengthen database security through prepared statements.
- Improve order processing and inventory management.
- Deploy the application to a live hosting environment.
- Enhance application security and validation.

## Project Status

Completed academic software development project, with further improvements identified for future development.

---

*Developed by Tshegofatso Chele.*

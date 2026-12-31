# Car Wash Management System

A web-based management system designed to streamline car wash business operations, including customer management, vehicle registration, service tracking, inventory control, purchasing, and financial reporting.

Built with **PHP, CodeIgniter 3, MySQL, Bootstrap, and JavaScript**.

## Screenshots

### Dashboard
![Dashboard](assets/screenshots/dashboard.jpg)

### Customer Management
![Customers](assets/screenshots/Customers.jpg)

### Vehicle Management
![Cars](assets/screenshots/Cars.jpg)

### Service Management
![Service Jobs](assets/screenshots/Service-Jobs.jpg)

### Service Packages
![Service Packages](assets/screenshots/Service-Package.jpg)

### Inventory Management
![Inventory](assets/screenshots/Inventory.jpg)

### Purchase Orders
![Purchase Orders](assets/screenshots/Purchase-Orders.jpg)

### System Settings
![Settings](assets/screenshots/setting.jpg)

## Key Features

- **Dashboard:** Overview of business activities and operational statistics.
- **Customer Management:** Manage customer records and customer groups.
- **Vehicle Management:** Register and manage customer vehicles.
- **Service Management:** Create, track, and manage car wash service jobs.
- **Service Packages:** Define service packages and associated tasks.
- **Technician Management:** Assign technicians and track service progress.
- **Inventory Management:** Manage materials, stock movements, and inventory requests.
- **Supplier Management:** Maintain supplier information.
- **Purchase Orders:** Create, manage, and receive purchase orders.
- **Invoicing and Payments:** Generate invoices and manage service payments.
- **Financial Reporting:** Review business income, expenses, and profit/loss.
- **System Settings:** Configure application settings and users.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| CodeIgniter 3 | MVC framework |
| MySQL | Database |
| Bootstrap | Responsive UI |
| JavaScript / jQuery | Frontend interactions |
| HTML5 / CSS3 | Interface structure and styling |

## Installation

### Requirements

- PHP 7.4 or compatible PHP version
- MySQL
- Apache Web Server
- XAMPP, WAMP, or equivalent local development environment

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/mohsen-sojoudi/car-wash-management-system.git
   ```

2. Move the project into your web server's document root.

3. Create a MySQL database.

4. Configure the database connection in:

   ```text
   application/config/database.php
   ```

5. Configure the application base URL in:

   ```text
   application/config/config.php
   ```

6. Make sure the application has write permissions for its required cache and log directories.

7. Open the project in your browser.

   ```text
   http://localhost/carwash/
   ```

## Project Structure

```text
car-wash-management-system/
├── application/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── third_party/
├── assets/
│   ├── css/
│   ├── images/
│   ├── js/
│   └── screenshots/
├── system/
├── .gitignore
├── .htaccess
├── index.php
└── README.md
```

## Security Notes

- Database credentials and local configuration files are excluded from version control.
- Use a dedicated database account with appropriate permissions.
- Configure secure credentials before deploying to production.

## Author

**Dr. Mohsen Sojoudi**

Software Development & Technology Solutions  
PHP | MySQL | CodeIgniter | Laravel | Enterprise Systems

GitHub: [@mohsen-sojoudi](https://github.com/mohsen-sojoudi)

---

*This project is part of my software development portfolio.*

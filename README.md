# Inventory Management System

A full Laravel-based inventory system with product CRUD, purchases, sales, FIFO/LIFO costing, batch/expiry tracking, low stock alerts, and reporting.

## Features

- **Product CRUD** - Create, read, update, delete products with SKU, category, unit, sale price, low stock alert
- **Purchase Module** - Record purchases with multiple items, batch numbers, expiry dates
- **Sale Module** - Record sales with automatic stock deduction
- **Automatic Stock Updates** - Stock updates on every purchase and sale
- **Low Stock Alerts** - Dashboard and reports show products at or below alert level
- **Out of Stock Purchase Tracking** - Count of products purchased when they were out of stock
- **FIFO/LIFO Costing** - Configurable per product
- **Batch/Expiry Tracking** - Track batch numbers and expiry dates on stock
- **Reporting** - Inventory, sales, purchases reports with date filters

## Installation (from scratch)

### 1. Prerequisites
- PHP 8.2+
- Composer
- MySQL (XAMPP) or SQLite

### 2. Database Setup

**Option A: MySQL (XAMPP)**
1. Start XAMPP Apache and MySQL
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Create database: `inventory_system`
4. In `.env`, ensure:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=inventory_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```

**Option B: SQLite**
1. In `.env`, change to:
   ```
   DB_CONNECTION=sqlite
   # Comment out or remove DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
   ```
2. Create file: `touch database/database.sqlite` (or create empty file manually)

### 3. Run Setup Commands

```bash
cd c:\xampp\inventory-system

# Generate app key (if not set)
php artisan key:generate

# Run migrations
php artisan migrate

# (Optional) Link storage for file uploads
php artisan storage:link
```

### 4. Run the Application

**Option A: Built-in server**
```bash
php artisan serve
```
Then visit: http://127.0.0.1:8000

**Option B: XAMPP Apache**
1. Copy or move project to `c:\xampp\htdocs\inventory-system`
2. Visit: http://localhost/inventory-system/public

Or create a virtual host pointing to `public` folder.

## Usage

1. **Products** - Add products first. Set SKU, name, sale price, low stock alert, costing method (FIFO/LIFO).
2. **Purchases** - Record purchases. Select product, quantity, unit cost. Optionally add batch number and expiry date. If product was out of stock, it's automatically tracked.
3. **Sales** - Record sales. Only in-stock products appear. Stock is deducted using FIFO/LIFO.
4. **Reports** - View low stock alerts, out-of-stock purchases, inventory, sales and purchases by date.

## Project Structure

```
app/
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── ProductController.php
│   ├── PurchaseController.php
│   ├── SaleController.php
│   └── ReportController.php
├── Models/
│   ├── Product.php
│   ├── StockBatch.php
│   ├── Purchase.php
│   ├── PurchaseItem.php
│   ├── Sale.php
│   ├── SaleItem.php
│   └── Setting.php
└── Services/
    └── InventoryService.php  # FIFO/LIFO, stock updates

database/migrations/
├── create_products_table
├── create_stock_batches_table  # Batch/expiry tracking
├── create_purchases_table
├── create_purchase_items_table  # was_out_of_stock, quantity_when_out_of_stock
├── create_sales_table
├── create_sale_items_table
└── create_settings_table
```

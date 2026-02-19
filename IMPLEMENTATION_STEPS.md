# Implementation Steps - Inventory Management System

## What Was Created

### 1. Database Schema (Migrations)

| Table | Purpose |
|-------|---------|
| `products` | Product master: name, sku, category, unit, sale_price, current_stock, low_stock_alert, costing_method (FIFO/LIFO) |
| `stock_batches` | Batch/expiry tracking: product_id, batch_number, quantity, unit_cost, expiry_date, purchase_id |
| `purchases` | Purchase headers: purchase_number, supplier_name, total_amount, notes, purchased_at |
| `purchase_items` | Purchase lines: product_id, quantity, unit_cost, batch_number, expiry_date, **was_out_of_stock**, **quantity_when_out_of_stock** |
| `sales` | Sale headers: sale_number, customer_name, total_amount, total_cost, notes, sold_at |
| `sale_items` | Sale lines: product_id, quantity, unit_price, unit_cost |
| `settings` | Key-value for system settings (e.g. default costing method) |

### 2. Models
- **Product** - relationships to stockBatches, purchaseItems, saleItems; `isLowStock()`, `isOutOfStock()` helpers
- **StockBatch** - belongs to Product, Purchase; `isExpired()` helper
- **Purchase** / **PurchaseItem** - `generatePurchaseNumber()`
- **Sale** / **SaleItem** - `generateSaleNumber()`
- **Setting** - `get()`, `set()` for cached key-value config

### 3. InventoryService
- `processPurchase()` - creates stock batches, increments product stock, tracks out-of-stock purchases
- `processSale()` - deducts stock using FIFO or LIFO, calculates COGS, validates sufficient stock

### 4. Controllers
- **ProductController** - full CRUD, search, low-stock filter
- **PurchaseController** - index, create, store, show
- **SaleController** - index, create, store, show
- **ReportController** - overview (low stock, out-of-stock purchases), inventory, sales, purchases
- **DashboardController** - stats, recent purchases/sales

### 5. Views (Blade)
- Layout with Bootstrap 5
- Products: index (listing), create, edit, show (with batch table)
- Purchases: index, create (dynamic item rows), show (with out-of-stock badge)
- Sales: index, create (dynamic rows, auto-fill price), show
- Reports: index, inventory, sales, purchases
- Dashboard

### 6. Features Implemented
- ✅ Product CRUD
- ✅ Product listing with search and low-stock filter
- ✅ Purchase with quantity, batch #, expiry
- ✅ Sale with quantity
- ✅ Automatic stock updates
- ✅ Low stock alerts (dashboard + reports)
- ✅ FIFO/LIFO inventory costing
- ✅ Batch/expiry tracking
- ✅ Out-of-stock purchase count (quantity purchased when product was OOS)
- ✅ Reporting (inventory, sales, purchases by date)

## How to Run

```bash
cd c:\xampp\inventory-system
php artisan serve
```
Then open: http://127.0.0.1:8000

## Switch to MySQL
1. Start MySQL in XAMPP
2. Create database `inventory_system` in phpMyAdmin
3. In `.env`: set `DB_CONNECTION=mysql`, `DB_DATABASE=inventory_system`, `DB_USERNAME=root`, `DB_PASSWORD=`
4. Run `php artisan migrate`

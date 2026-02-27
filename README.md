# Inventory & Warehouse Management API

This is a professional, modular RESTful API built with Laravel 12. It manages inventory across multiple warehouses with integrated RBAC (Role-Based Access Control) using Spatie.

## Prerequisites
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Git

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd IZAM
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   - Copy `.env.example` to `.env`
   - Update your database credentials in `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=izam
     DB_USERNAME=root
     DB_PASSWORD=your_password
     ```
   - Generate app key:
     ```bash
     php artisan key:generate
     ```

4. **Migrations & Seeding**
   - Run the migrations and seed the database with initial roles, permissions, and test data:
     ```bash
     php artisan migrate --seed
     ```
     *Note: This will create an admin user (`admin@izam.com` / `password`) and initial inventory data.*

5. **Start Server**
   ```bash
   php artisan serve
   ```

## Testing

The project uses PHPUnit for automated testing (Unit, Feature, and Event tests).

- **To run all tests:**
  ```bash
  php artisan test
  ```

- **To run tests for specific modules:**
  ```bash
  php artisan test Modules/Inventory/tests
  php artisan test Modules/TeamManagement/tests
  ```

## Key Features Implemented
- **Modular Architecture**: Clean separation between `Inventory` and `TeamManagement`.
- **Advanced RBAC**: Using Spatie Laravel Permission with custom Policies.
- **Stock Integrity**: Pessimistic locking (`lockForUpdate`) on transfers to prevent race conditions.
- **Performance**: Smart caching for warehouse inventory with active invalidation.
- **Reliability**: Soft deletes for Items and Warehouses; Atomic transactions for all stock movements.
- **Real-time Notifications**: Low stock detection events (Threshold set at < 10 units).

## API Documentation
A Postman collection is included in the root directory: `IZAM_Inventory_API.postman_collection.json`. 
Import it into Postman to start testing the endpoints.

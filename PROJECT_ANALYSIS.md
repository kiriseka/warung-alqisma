# 📊 Project Analysis & System Architecture: Warung Al-Qisma

---

## 1. 🌟 System Overview & Business Domain
**Warung Al-Qisma** is a multi-branch Point of Sale (POS) and inventory management web application designed for a 3-branch grocery store chain in Indonesia.

- **Centralized Master Data**: Enterprise-wide Product Catalog (Master Products) and Categories.
- **Decentralized Branch Operations**: Independent stock management, branch pricing (purchase & selling prices), supplier management, cashier transactions, wholesale procurement ("Kulakan"), and stock audit logs per branch (`Al-Qisma 1`, `Al-Qisma 2`, `Al-Qisma 3`).
- **Mobile-First UX/UI**: Mobile-first layout with bottom navigation bar for mobile devices, scaling up seamlessly to a desktop left sidebar and split-screen POS interface.

---

## 2. 🛠️ Tech Stack & Dependencies

| Layer | Technology | Specification / Version |
| :--- | :--- | :--- |
| **Framework** | PHP / Laravel | PHP 8.3+ / [Laravel 13](file:///d:/laravel/warung-alqisma/composer.json#L13) |
| **Reactivity** | Livewire & Blaze | [Livewire 4.1](file:///d:/laravel/warung-alqisma/composer.json#L16) & Livewire Blaze v1.0 |
| **Styling** | Tailwind CSS | Tailwind CSS v4 (Mobile-First Utility Layouts) |
| **Database** | MySQL / SQLite | SQLite (Local Dev/Testing) / MySQL (Production) |
| **Testing** | Pest PHP | [Pest v4.7](file:///d:/laravel/warung-alqisma/composer.json#L28) with Laravel Plugin |
| **Code Quality** | Pint & Larastan | Laravel Pint 1.27 & Larastan 3.9 |

---

## 3. 👤 Roles & Access Control (RBAC)

Defined in the `role` column of the [User](file:///d:/laravel/warung-alqisma/app/Models/User.php) model:

1. **`super_admin`** (`store_id = NULL`):
   - Full access across all system modules: Master Data (Stores, Users, Suppliers, Categories, Products), Store Inventory, POS, Reports, and Procurement (Buying).
2. **`supervisor`** (`store_id = NULL`):
   - Multi-branch visibility across Reports, Inventory, Procurement, and POS.
   - **POS Store Selector**: In POS mode, supervisors must select an active store branch from a mandatory dropdown before conducting sales.
3. **`kasir` (Cashier)** (`store_id != NULL`):
   - Bound strictly to their assigned store via `StoreScope` ([StoreScope.php](file:///d:/laravel/warung-alqisma/app/Models/Scopes/StoreScope.php)).
   - Performs POS sales transactions and views branch inventory. The store selector dropdown in POS is hidden.

---

## 4. 🗄️ Database Architecture & Data Model

```mermaid
erDiagram
    STORES ||--o{ USERS : "employs"
    STORES ||--o{ STORE_PRODUCTS : "manages stock"
    STORES ||--o{ SUPPLIERS : "registers"
    STORES ||--o{ TRANSACTIONS : "records sales"
    STORES ||--o{ BUYING_TRANSACTIONS : "records procurement"
    
    CATEGORIES ||--o{ PRODUCTS : "classifies"
    PRODUCTS ||--o{ STORE_PRODUCTS : "branch pricing/stock"
    
    SUPPLIERS ||--o{ STORE_PRODUCTS : "supplies"
    
    TRANSACTIONS ||--o{ TRANSACTION_DETAILS : "contains"
    PRODUCTS ||--o{ TRANSACTION_DETAILS : "sold items"
    
    BUYING_TRANSACTIONS ||--o{ BUYING_TRANSACTION_ITEMS : "contains"
    PRODUCTS ||--o{ BUYING_TRANSACTION_ITEMS : "procured items"
```

### Core Migration Files & Tables:
- **`stores`**: Branch details ([0001_01_00_000000_create_stores_table.php](file:///d:/laravel/warung-alqisma/database/migrations/0001_01_00_000000_create_stores_table.php)).
- **`users`**: User authentication & role mapping ([0001_01_01_000000_create_users_table.php](file:///d:/laravel/warung-alqisma/database/migrations/0001_01_01_000000_create_users_table.php)).
- **`categories`** & **`products`**: Centralized master catalog ([2026_07_28_092707_create_categories_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092707_create_categories_table.php) & [2026_07_28_092708_create_products_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092708_create_products_table.php)).
- **`store_products`**: Store-level inventory, local purchase/selling prices, and minimum stock alerts ([2026_07_28_092709_create_store_products_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092709_create_store_products_table.php)).
- **`suppliers`**: Store-level vendors ([2026_07_28_092706_create_suppliers_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092706_create_suppliers_table.php)).
- **`transactions`** & **`transaction_details`**: Point of Sale customer invoices and items ([2026_07_28_092710_create_transactions_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092710_create_transactions_table.php)).
- **`buying_transactions`** & **`buying_transaction_items`**: Procurement headers & items ([2026_07_30_000001_create_buying_transactions_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_30_000001_create_buying_transactions_table.php)).
- **`stock_histories`**: Audit trail of all inventory changes (`in`, `out`, `adjustment`) ([2026_07_28_092712_create_stock_histories_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_07_28_092712_create_stock_histories_table.php)).

---

## 5. 🧱 Application Components & Routing

### 🛣️ Routes ([routes/web.php](file:///d:/laravel/warung-alqisma/routes/web.php))
- `/login`: Guest authentication ([App\Livewire\Auth\Login](file:///d:/laravel/warung-alqisma/app/Livewire/Auth/Login.php))
- `/pos`: Livewire POS Interface ([App\Livewire\Pos\Index](file:///d:/laravel/warung-alqisma/app/Livewire/Pos/Index.php))
- `/inventory/store-products`: Store Inventory ([App\Livewire\Inventory\StoreProducts](file:///d:/laravel/warung-alqisma/app/Livewire/Inventory/StoreProducts.php))
- `/buying`: Procurement/Kulakan ([App\Livewire\Buying\Index](file:///d:/laravel/warung-alqisma/app/Livewire/Buying/Index.php))
- `/reports`: Executive Reports ([App\Livewire\Reports\Index](file:///d:/laravel/warung-alqisma/app/Livewire/Reports/Index.php))
- `/master/*`: Super Admin Master Data CRUD (Stores, Users, Suppliers, Categories, Products)

### 🎨 Views & Layouts
- **Layout Template**: [app.blade.php](file:///d:/laravel/warung-alqisma/resources/views/components/layouts/app.blade.php)
- **Navigation**: Dynamic mobile bottom bar and desktop sidebar adapting based on authenticated role.

---

## 6. 🧪 Testing & Verification
The test suite utilizes **Pest PHP** located in `tests/Feature/`:
- [DatabaseSchemaTest.php](file:///d:/laravel/warung-alqisma/tests/Feature/DatabaseSchemaTest.php): Schema, migrations, & model relationships validation.
- [PosAndModulesTest.php](file:///d:/laravel/warung-alqisma/tests/Feature/PosAndModulesTest.php): POS transaction flows, stock deduction, and scope isolation.
- [BuyingTransactionTest.php](file:///d:/laravel/warung-alqisma/tests/Feature/BuyingTransactionTest.php): Wholesale stock procurement & stock history logs.
- [BuyingInterfaceTest.php](file:///d:/laravel/warung-alqisma/tests/Feature/BuyingInterfaceTest.php): Livewire procurement UI testing.

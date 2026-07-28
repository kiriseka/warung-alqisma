1. Project Overview
Store Name: Al-Qisma.
Description: A web-based Point of Sales (POS) and inventory management system designed for 3 grocery store branches. The system uses a centralized product catalog and suppliers, but stock, and pricing (purchase/selling) are managed independently per branch.
Design Philosophy: Strictly Mobile-First. The primary users will access this via smartphones, so the UI/UX must prioritize mobile usability while scaling up gracefully for laptop/desktop screens.

2. Tech Stack Requirements
Backend & Framework: Laravel 11+

Frontend/Reactivity: Livewire 3+ (for reactive POS and cart management without page reloads).

Styling: Tailwind CSS (must heavily utilize utility classes for responsive design, e.g., w-full md:w-1/2).

Database: MySQL.

3. UI/UX & Responsive Guidelines (CRITICAL)
Mobile-First Approach: Design for mobile screens first. Use Tailwind's md:, lg: prefixes to adjust layouts for larger screens.

Navigation:

Mobile: Use a Bottom Navigation Bar for core modules (POS, Inventory, Reports) and a Hamburger Menu for settings/master data.

Desktop: Transform the navigation into a persistent Left Sidebar.

POS Interface (Cashier):

Mobile: The product list and cart must be stacked or toggleable via tabs/modals to save screen space. Buttons (Add to Cart, Checkout) must be large and thumb-friendly.

Desktop: Display a split-screen layout (Product Grid on the left, Cart/Checkout on the right).

Data Tables (Inventory/Reports):

Mobile: Render tables as stacked cards to prevent horizontal scrolling issues.

Desktop: Render as standard data tables.

Color theme: Purple (#a7abde) with green accent (#b5c99a)

4. Roles & Permissions (RBAC)
roles defined in the users table (role column):

super_admin: store_id = NULL. Full access to the entire system (CRUD Users, Stores, Products, Global Reports).

supervisor: store_id = NULL. Can view reports and inventory across all 3 stores. Special POS Rule: When accessing the POS page, the Supervisor must explicitly select a store via a mandatory dropdown before initiating any transaction.

kasir: store_id = NOT NULL (bound to 1 specific store). Can only perform transactions (POS) and view stock within their assigned store. Special Rule: Implement Laravel Global Scopes on related models so queries automatically filter where('store_id', Auth::user()->store_id). Hide the store selection dropdown on the POS page.

5. Core Database Schema & Relationships
Generate migrations and models with the following relationships:

stores: id, name, address

suppliers: id, store_id, name, phone

users: id, store_id (nullable), name, email, password, role (enum: super_admin, supervisor, kasir)

categories: id, name

products (Master Catalog): id, category_id, sku, name, unit

store_products (Branch Inventory): id, store_id, product_id, supplier_id, purchase_price, selling_price, stock, min_stock

transactions: id, store_id, user_id, invoice_number, total_amount, payment_method, created_at

transaction_details: id, transaction_id, product_id, quantity, price (selling price copied from store_products at checkout), subtotal

stock_histories: id, store_id, product_id, supplier_id (nullable), user_id, type (enum: in, out, adjustment), quantity, note, created_at

6. Core Modules to Build
Module 1: Auth & Layout: Login system and a responsive layout (Bottom Nav for mobile, Sidebar for desktop) adapting to user roles.

Module 2: Master Data: CRUD for Stores, Users, Suppliers, Categories, and Products (Master Catalog). Restricted to super_admin.

Module 3: Inventory (Store Products): Interface to map Master Products to specific stores, setting local prices and stock. Includes a "Restock" feature that increments stock in store_products and logs an 'in' type to stock_histories.

Module 4: Livewire POS (Cashier):

Highly responsive, reactive page.

Search by sku or name (filtered by active store).

In-memory Livewire cart state.

Automatic total calculation.

Checkout process: Save to transactions and transaction_details, decrement stock in store_products, and log 'out' type in stock_histories.

Module 5: Reports: Daily/monthly sales and profit/loss reports, segmented by store.

7. AI Implementation Steps (Follow Strictly)
Work iteratively. Do not generate all modules at once.

Step 1: Create Migrations, Factories/Seeders, and Models (including relationships and Global Scopes for the 'kasir' role). Wait for my confirmation.

Step 2: Build Auth, Gates/Middleware, and the responsive Layout (Mobile Bottom Nav & Desktop Sidebar). Wait for my confirmation.

Step 3: Develop the Livewire POS module, ensuring the mobile layout uses stacked views/modals and large buttons, while desktop uses a split-screen. Wait for my confirmation.

Step 4: Develop Inventory and Master Data modules (using responsive card-based tables for mobile).
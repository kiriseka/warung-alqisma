# Implementation Plan: Inter-Store Stock Transfer Module

Implement an Inter-Store Stock Transfer workflow to support the Centralized Hub-and-Spoke model (bulk buying at Al-Qisma 1 and transferring stock/pricing to satellite branches Al-Qisma 2 & Al-Qisma 3).

## User Review Required

> [!IMPORTANT]
> - **State Machine Flow**: Stock will be deducted from the source store at dispatch (`in_transit`) and added to the destination store only upon receiver confirmation (`received`).
> - **COGS & Price Syncing**: When receiving transfers, `store_products.purchase_price` (COGS) and `store_products.selling_price` at the destination branch will automatically sync with the source branch snapshot to ensure financial reports remain accurate.
> - **Access Control**: Super Admins and Supervisors can initiate transfers between any stores. Cashiers (`kasir`) can only view or receive transfers sent to their assigned branch.

## Open Questions

> [!NOTE]
> None. Requirements are clear.

---

## Proposed Changes

### Database & Models

#### [NEW] [2026_08_02_000001_create_stock_transfers_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_08_02_000001_create_stock_transfers_table.php)
- Migration for `stock_transfers` table containing: `id`, `transfer_number` (unique), `source_store_id`, `destination_store_id`, `sender_id`, `receiver_id` (nullable), `status` (`pending`, `in_transit`, `received`, `cancelled`), `note`, `shipped_at`, `received_at`, timestamps.

#### [NEW] [2026_08_02_000002_create_stock_transfer_items_table.php](file:///d:/laravel/warung-alqisma/database/migrations/2026_08_02_000002_create_stock_transfer_items_table.php)
- Migration for `stock_transfer_items` table containing: `id`, `stock_transfer_id`, `product_id`, `qty_shipped`, `qty_received` (nullable), `purchase_price`, `selling_price`, timestamps.

#### [NEW] [StockTransfer.php](file:///d:/laravel/warung-alqisma/app/Models/StockTransfer.php)
- Model representing transfer header with relations: `sourceStore()`, `destinationStore()`, `sender()`, `receiver()`, `items()`.

#### [NEW] [StockTransferItem.php](file:///d:/laravel/warung-alqisma/app/Models/StockTransferItem.php)
- Model representing line items with relations: `stockTransfer()`, `product()`.

#### [MODIFY] [Store.php](file:///d:/laravel/warung-alqisma/app/Models/Store.php)
- Add `transfersSent()` (`source_store_id`) and `transfersReceived()` (`destination_store_id`) relations.

---

### Business Logic & Services

#### [NEW] [StockTransferService.php](file:///d:/laravel/warung-alqisma/app/Services/StockTransferService.php)
- `createTransfer(array $data)`: Builds draft transfer record with line items snapshotting current `purchase_price` and `selling_price`.
- `dispatchTransfer(StockTransfer $transfer)`: Uses `DB::transaction()` and `StoreProduct::lockForUpdate()` to validate stock at source, decrement stock, log `stock_histories` (`type: out`), and transition status to `in_transit`.
- `receiveTransfer(StockTransfer $transfer, array $receivedQuantities)`: Uses `DB::transaction()` to update/create `store_products` at destination store, increment stock, sync `purchase_price` and `selling_price`, log `stock_histories` (`type: in`), log any discrepancy loss (`type: adjustment`), and mark status as `received`.
- `cancelTransfer(StockTransfer $transfer)`: Reverts stock if already `in_transit` and marks status as `cancelled`.

---

### Livewire Components & Views

#### [NEW] [Index.php](file:///d:/laravel/warung-alqisma/app/Livewire/Transfers/Index.php)
- Livewire component listing pending, in-transit, and completed stock transfers with store filtering and search.

#### [NEW] [Create.php](file:///d:/laravel/warung-alqisma/app/Livewire/Transfers/Create.php)
- Livewire component to compose a new transfer request: select source store, destination store, product search, quantities, and dispatch action.

#### [NEW] [Show.php](file:///d:/laravel/warung-alqisma/app/Livewire/Transfers/Show.php)
- Livewire detail view for receiving transfers with quantity verification inputs and dispatch/receive actions.

#### [NEW] [index.blade.php](file:///d:/laravel/warung-alqisma/resources/views/livewire/transfers/index.blade.php)
- Responsive mobile card / desktop table layout for transfer list.

#### [NEW] [create.blade.php](file:///d:/laravel/warung-alqisma/resources/views/livewire/transfers/create.blade.php)
- Form layout for initiating stock transfers.

#### [NEW] [show.blade.php](file:///d:/laravel/warung-alqisma/resources/views/livewire/transfers/show.blade.php)
- Inspection and receipt confirmation interface.

#### [MODIFY] [web.php](file:///d:/laravel/warung-alqisma/routes/web.php)
- Add `/transfers` routes protected by `auth` middleware.

#### [MODIFY] [app.blade.php](file:///d:/laravel/warung-alqisma/resources/views/components/layouts/app.blade.php)
- Add "Stock Transfers" navigation link to mobile bottom bar and desktop sidebar.

---

### Automated Tests

#### [NEW] [StockTransferTest.php](file:///d:/laravel/warung-alqisma/tests/Feature/StockTransferTest.php)
- Test creating a transfer from Al-Qisma 1 to Al-Qisma 3.
- Test dispatch stock deduction with pessimistic row lock.
- Test receipt stock addition and automatic COGS & selling price synchronization.
- Test discrepancy logging when received quantity is lower than shipped quantity.

---

## Verification Plan

### Automated Tests
- Run Pest test suite:
  ```bash
  php artisan test --compact --filter=StockTransferTest
  ```
- Run full regression test suite:
  ```bash
  php artisan test --compact
  ```

### Manual Verification
1. Log in as Super Admin or Supervisor.
2. Navigate to **Stock Transfers** -> **Create Transfer**.
3. Select Source: `Al-Qisma 1`, Destination: `Al-Qisma 3`.
4. Add 20 units of `Water 500ml`. Click **Dispatch Stock**.
5. Verify Al-Qisma 1 stock decrements by 20 and status changes to `in_transit`.
6. Switch to `Al-Qisma 3` cashier/supervisor view, click **Receive Transfer**.
7. Confirm 20 units received.
8. Verify Al-Qisma 3 inventory now contains 20 units with matching purchase & selling prices.

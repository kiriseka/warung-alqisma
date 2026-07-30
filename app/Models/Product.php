<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'unit',
    ];

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<StoreProduct, $this>
     */
    public function storeProducts(): HasMany
    {
        return $this->hasMany(StoreProduct::class);
    }

    /**
     * @return HasMany<TransactionDetail, $this>
     */
    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * @return HasMany<StockHistory, $this>
     */
    public function stockHistories(): HasMany
    {
        return $this->hasMany(StockHistory::class);
    }

    /**
     * @return HasMany<BuyingTransactionItem, $this>
     */
    public function buyingTransactionItems(): HasMany
    {
        return $this->hasMany(BuyingTransactionItem::class);
    }

    /**
     * @return BelongsToMany<BuyingTransaction, $this>
     */
    public function buyingTransactions(): BelongsToMany
    {
        return $this->belongsToMany(BuyingTransaction::class, 'buying_transaction_items')
            ->withPivot(['item_name', 'quantity', 'unit', 'unit_price', 'discount', 'subtotal'])
            ->withTimestamps();
    }
}

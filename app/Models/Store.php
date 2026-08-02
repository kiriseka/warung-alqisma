<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    /** @use HasFactory<\Database\Factories\StoreFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
    ];

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<Supplier, $this>
     */
    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    /**
     * @return HasMany<StoreProduct, $this>
     */
    public function storeProducts(): HasMany
    {
        return $this->hasMany(StoreProduct::class);
    }

    /**
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * @return HasMany<StockHistory, $this>
     */
    public function stockHistories(): HasMany
    {
        return $this->hasMany(StockHistory::class);
    }

    /**
     * @return HasMany<BuyingTransaction, $this>
     */
    public function buyingTransactions(): HasMany
    {
        return $this->hasMany(BuyingTransaction::class);
    }

    /**
     * @return HasMany<StockTransfer, $this>
     */
    public function transfersSent(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'source_store_id');
    }

    /**
     * @return HasMany<StockTransfer, $this>
     */
    public function transfersReceived(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'destination_store_id');
    }
}

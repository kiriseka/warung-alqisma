<?php

namespace App\Models;

use App\Models\Scopes\StoreScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy([StoreScope::class])]
class BuyingTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\BuyingTransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'store_id',
        'supplier_id',
        'user_id',
        'invoice_code',
        'invoice_number',
        'transaction_date',
        'total_items',
        'total_amount',
        'payment_method',
        'cashier',
        'source_image',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'total_items' => 'integer',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Store, $this>
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<BuyingTransactionItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(BuyingTransactionItem::class);
    }

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'buying_transaction_items')
            ->withPivot(['item_name', 'quantity', 'unit', 'unit_price', 'discount', 'subtotal'])
            ->withTimestamps();
    }
}

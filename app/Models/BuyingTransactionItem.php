<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuyingTransactionItem extends Model
{
    /** @use HasFactory<\Database\Factories\BuyingTransactionItemFactory> */
    use HasFactory;

    protected $fillable = [
        'buying_transaction_id',
        'product_id',
        'item_name',
        'quantity',
        'unit',
        'unit_price',
        'discount',
        'subtotal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'discount' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<BuyingTransaction, $this>
     */
    public function buyingTransaction(): BelongsTo
    {
        return $this->belongsTo(BuyingTransaction::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

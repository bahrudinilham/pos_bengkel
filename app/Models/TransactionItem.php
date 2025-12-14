<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'transaction_id',
        'item_type',
        'product_id',
        'service_id',
        'mechanic_id',
        'item_name',
        'unit_price',
        'quantity',
        'discount',
        'subtotal',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'unit_price' => 'decimal:2',
        'quantity' => 'integer',
        'discount' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Get the transaction that owns this item.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the product for this item (if applicable).
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the service for this item (if applicable).
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the mechanic assigned to this item.
     */
    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class);
    }

    /**
     * Check if this item is a product.
     */
    public function isProduct(): bool
    {
        return $this->item_type === 'product';
    }

    /**
     * Check if this item is a service.
     */
    public function isService(): bool
    {
        return $this->item_type === 'service';
    }

    /**
     * Calculate the subtotal for this item.
     */
    public function calculateSubtotal(): float
    {
        return ($this->unit_price * $this->quantity) - $this->discount;
    }

    /**
     * Get the related item (product or service).
     */
    public function getItemAttribute()
    {
        return $this->isProduct() ? $this->product : $this->service;
    }
}

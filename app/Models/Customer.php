<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    /**
     * Get the vehicles owned by this customer.
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    /**
     * Get the transactions for this customer.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the total amount spent by this customer.
     */
    public function getTotalSpentAttribute(): float
    {
        return $this->transactions()
            ->where('status', 'completed')
            ->sum('total');
    }

    /**
     * Get the number of transactions for this customer.
     */
    public function getTransactionCountAttribute(): int
    {
        return $this->transactions()
            ->where('status', 'completed')
            ->count();
    }
}

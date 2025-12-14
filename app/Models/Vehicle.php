<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'license_plate',
        'brand',
        'model',
        'year',
        'color',
        'notes',
    ];

    /**
     * Get the customer that owns this vehicle.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the transactions for this vehicle.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the service history for this vehicle.
     * Returns transactions ordered by date descending.
     */
    public function serviceHistory()
    {
        return $this->transactions()
            ->with(['items', 'mechanic', 'user'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Get the full vehicle description.
     */
    public function getFullDescriptionAttribute(): string
    {
        $parts = [$this->brand, $this->model];
        
        if ($this->year) {
            $parts[] = "({$this->year})";
        }
        
        if ($this->color) {
            $parts[] = "- {$this->color}";
        }
        
        return implode(' ', $parts);
    }

    /**
     * Get the formatted license plate.
     */
    public function getFormattedLicensePlateAttribute(): string
    {
        return strtoupper($this->license_plate);
    }
}

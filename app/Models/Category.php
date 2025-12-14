<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
    ];

    /**
     * Get the products in this category.
     * Only applicable for categories with type 'product'.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the services in this category.
     * Only applicable for categories with type 'service'.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Scope to filter product categories.
     */
    public function scopeProductCategories($query)
    {
        return $query->where('type', 'product');
    }

    /**
     * Scope to filter service categories.
     */
    public function scopeServiceCategories($query)
    {
        return $query->where('type', 'service');
    }
}

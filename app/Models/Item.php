<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    /**
     * Mass-assignable attributes for secure bulk operations.
     * Implements Laravel's mass assignment protection pattern.
     */
    protected $fillable = ['name', 'unit', 'quantity'];

    /**
     * Define one-to-many relationship with Transaction model.
     * Enables navigation from inventory item to its transaction history.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

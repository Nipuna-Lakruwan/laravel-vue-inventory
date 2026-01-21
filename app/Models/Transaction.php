<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Mass-assignable attributes for transaction record creation.
     * Ensures data integrity through explicit field declaration.
     */
    protected $fillable = ['item_id', 'type', 'amount', 'reason'];

    /**
     * Define inverse one-to-many relationship with Item model.
     * Enables access to parent inventory item from transaction record.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}

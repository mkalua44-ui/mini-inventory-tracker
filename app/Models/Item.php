<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'category',
        'quantity',
    ];

    //automatically determine the status of stock based on the quantity
    public function getStatusAttribute(): string
    {
        if ($this->quantity == 0) {
            return 'Out of Stock';
        } elseif ($this->quantity <= 5) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }
}

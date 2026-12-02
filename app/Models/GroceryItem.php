<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroceryItem extends Model
{
    protected $table = 'grocery_items';

    protected $fillable = ['item', 'aisle', 'qty', 'in_cart'];

    protected $casts = ['in_cart' => 'boolean'];
}

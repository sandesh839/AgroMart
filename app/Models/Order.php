<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //order items relation
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

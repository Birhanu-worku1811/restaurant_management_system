<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['time', 'total_price', 'total_items', 'status', 'waiter_id'];

    public function waiter()
    {
        return $this->belongsTo(Waiter::class);
    }
}

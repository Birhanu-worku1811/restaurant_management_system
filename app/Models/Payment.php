<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['waiter_id', 'cash', 'bank', 'unpaid', 'date', 'returned', 'outcome'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Explicitly defines the database table name
    protected $table = 'orders';

    // Whitelists fields to safely allow mass-assignment injections
    protected $fillable = [
        'customer_name',
        'items',
        'total_price',
        'status',
    ];
}
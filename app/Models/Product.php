<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'image',
        'is_available',
    ];

    public $timestamps = false;

    /**
     * Dynamically convert the database file string into a live Supabase Public URL
     */
    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return null;
        }

        // Base public distribution endpoint structure for Supabase Storage buckets
        $baseUrl = rtrim(env('https://mezripauqxfhadzemgcz.supabase.co/rest/v1/'), '/') . '/storage/v1/object/public/';

        // Since your database values already start with 'products/', it appends perfectly
        return $baseUrl . $this->image;
    }
}
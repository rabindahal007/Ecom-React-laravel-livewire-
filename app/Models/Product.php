<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'is_active',  // ✅ new field
        'in_stock',    // ✅ new field
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'is_active' => 'boolean', // ✅ cast to true/false
        'in_stock'  => 'boolean', // ✅ cast to true/false
    ];
}

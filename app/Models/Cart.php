<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'idCart',
        'number',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
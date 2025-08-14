<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'quantity',
        'category_id',
        'image',
        'sale', 
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

   public function getImageUrlAttribute(): string
{
    if ($this->image) {
        $imagePath = str_replace('storage/', '', $this->image);
            return asset('storage/' . $imagePath);
    }
    return asset('storage/default-product.jpg'); 
}
public function favorites()
{
    return $this->hasMany(Favorite::class);
}
public function isFavoritedByUser($userId = null)
{
    if (!$userId && auth()->check()) {
        $userId = auth()->id();
    }
    
    return $userId ? $this->favorites()->where('user_id', $userId)->exists() : false;
}
}

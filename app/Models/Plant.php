<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Category;

class Plant extends Model
{
    use HasFactory;
    protected $fillable = ['name', 
    'description', 
    'price', 
    'category_id', 
    'location_id',
    'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}

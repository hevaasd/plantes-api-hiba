<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'city'
    ];

    //that means bli a location can have many plants
    public function plants()
    {
        return $this->hasMany(Plant::class);
    }
}
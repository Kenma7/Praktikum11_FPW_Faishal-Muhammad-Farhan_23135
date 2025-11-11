<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Supplier extends Model
{

    use HasFactory;

    protected $table = 'suppliers';
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
    ];

    //Realsi ke table product
    public function product()
    {
        return $this->hasMany(Product::class);
    }
}

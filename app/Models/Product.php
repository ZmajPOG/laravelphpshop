<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','description','price_cents','image_url'];

    public function getPriceAttribute(): string
    {
        return number_format($this->price_cents / 100, 2);
    }
}

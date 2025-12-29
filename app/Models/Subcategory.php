<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = ['category_id','name','slug','image'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function uploads() {
        return $this->belongsTo(Upload::class);
    }
    public function fields()
{
    return $this->hasMany(\App\Models\ProductField::class, 'subcategory_id');
}

}

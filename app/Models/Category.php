<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name','slug' ,'image','page_link',];

    public function uploads()
    {
        return $this->hasMany(Upload::class);
    }
    public function subcategories()
{
    return $this->hasMany(\App\Models\Subcategory::class);
}

}

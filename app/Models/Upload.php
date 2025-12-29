<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $fillable = [
        'publisher_id',
        'category_id',
        'subcategory_id',
        'title',
        'description', 
        'type',
        'price',
        'admin_commission_percent', 
        'file_path',
        'thumbnail',
        'sample_images',
        'views',
        'status',
    ];

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function purchases()
    {
        return $this->hasMany(\App\Models\Purchase::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

  
public function subcategory()
{
    return $this->belongsTo(Subcategory::class);
}

}

<?php

// app/Models/Blog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','slug','excerpt','content',
        'category_id','image','date','views','comments','likes','price'
    ];

    protected $casts = [
    'date' => 'date',
];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

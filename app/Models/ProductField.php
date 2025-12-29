<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductField extends Model
{
    use HasFactory;

    protected $fillable = [
        'subcategory_id',
        'field_name',
        'field_type',
        'is_required',
        'options'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'options' => 'array'
    ];

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}

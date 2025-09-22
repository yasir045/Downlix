<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'upload_id',
        'item_title',
        'item_type',
        'price',
        'commission',         
        'publisher_earning',
        'payment_status',
        'purchased_at',
    ];

    // ✅ Relation: ek purchase ek user ka hoga
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relation: ek purchase ek upload se linked ho sakta hai
    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}

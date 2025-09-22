<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'country', 'contact', 'payout_method',
        'total_uploads', 'total_earnings', 'status','bank_name', 
        'account_number', 'ifsc_code', 'paypal_email', 'crypto_wallet'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class);
    }
    
}

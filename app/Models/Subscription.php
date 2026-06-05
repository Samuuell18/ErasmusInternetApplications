<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'name',
        'cost',
        'renewal_date',
        'renewal_period',
        'status',
        'category',
        'user_id',
    ];

    protected $casts = [
        'renewal_date' => 'date',
        'cost' => 'decimal:2',
    ];

    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

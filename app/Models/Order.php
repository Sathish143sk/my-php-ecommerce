<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PublicUser;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'payment_method',
        'total',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(PublicUser::class);
    }
    public function items()
{
    return $this->hasMany(OrderItem::class);
}

}

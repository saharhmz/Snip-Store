<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'snippet_id'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function snippet()
    {
        return $this->belongsTo(Snippet::class);
    }
}

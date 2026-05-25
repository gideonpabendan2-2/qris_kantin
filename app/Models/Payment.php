<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'snap_token', 'transaction_id', 'status'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
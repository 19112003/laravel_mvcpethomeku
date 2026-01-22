<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'tanggal_order',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_order' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service()
{
    return $this->belongsTo(Service::class);
}

}
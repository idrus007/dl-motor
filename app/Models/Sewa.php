<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sewa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice',
        'motor_id',
        'nama_customer',
        'no_hp',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi',
        'total_harga',
        'snap_token',
        'photo_ktp',
        'photo_sim',
        'metode_pembayaran'
    ];

    public function motor():BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {            
            do {
                $code = 'INV-' . mt_rand(100000, 999999);
            } while (self::where('invoice', $code)->exists());

            $model->invoice = $code;
        });
    }
}

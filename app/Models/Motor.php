<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Motor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merk',
        'model',
        'photo',
        'kapasitas_mesin',
        'no_polisi',
        'warna',
        'tahun',
        'harga',
    ];

    public function sewas():HasMany
    {
        return $this->hasMany(Sewa::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanSpp extends Model
{
    protected $table = 'tagihan_spp';
    
    protected $fillable = [
        'siswa_id',
        'bulan',
        'tahun',
        'nominal',
        'tanggal_jatuh_tempo',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'nominal' => 'integer',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranSpp::class, 'tagihan_spp_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class usulan extends Model
{
    protected $table = 'usulans';

    protected $fillable = [
        'user_id',
        'judul_usulan',
        'kategori',
        'deskripsi',
        'lokasi_proyek',
        'lampiran_berkas',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

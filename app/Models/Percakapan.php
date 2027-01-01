<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Percakapan extends Model
{
    protected $table = 'percakapan';

    protected $fillable = [
        'id_user',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function pesan(): HasMany
    {
        return $this->hasMany(Pesan::class, 'id_percakapan');
    }

    public function pesanTerakhir(): HasOne
    {
        return $this->hasOne(Pesan::class, 'id_percakapan')->latestOfMany();
    }

    public static function untukPelanggan(User $user): self
    {
        return self::firstOrCreate(['id_user' => $user->id]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $primaryKey = 'id_media';

    protected $fillable = [
        'public_id',
        'nama_file',
        'mime_type',
        'ukuran',
        'data',
    ];
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Tapcash extends Model
{
    protected $table = 'tapcash';
    protected $fillable = [
        'no_tapcash', 'uid', 'tipe', 'tanggal_expired', 'nama', 'npp', 'keterangan', 'perusahaan', 'status'
    ];
}

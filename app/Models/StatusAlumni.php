<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusAlumni extends Model
{
    protected $fillable = [
        'nama',
        'status',
        'keterangan',
        'tahun_lulus'
    ];
}

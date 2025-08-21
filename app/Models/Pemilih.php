<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pemilih extends Model
{
    protected $table = 'pemilih';
    protected $fillable = [
        'nkk','nik','nama','tempat_lahir','tanggal_lahir','sts_kawin','kelamin','alamat',
        'rt','rw','disabilitas','ektp','keterangan','sumber','tps','kecamatan','kelurahan'
    ];
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registrations';
    protected $fillable = [
        'nkk','nik','nama','tempat_lahir','tanggal_lahir','sts_kawin','kelamin','alamat',
        'rt','rw','disabilitas','ektp','keterangan','sumber','tps','kecamatan','kelurahan',
        'phone','ktp_path','kk_path','status'
    ];
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    protected $table = 'data_change_requests';
    protected $casts = ['changes' => 'array'];
    protected $fillable = ['pemilih_id','changes','status','notes'];
    public function pemilih(){ return $this->belongsTo(Pemilih::class); }
}

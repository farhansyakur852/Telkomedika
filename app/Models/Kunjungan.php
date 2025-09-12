<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $fillable = ['user_id', 'page', 'visited_at'];
    
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

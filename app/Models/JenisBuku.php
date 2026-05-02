<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBuku extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_buku'
    ];

    public function books(){
        return $this->hasMany(Books::class, 'jenis_id');
    }
}

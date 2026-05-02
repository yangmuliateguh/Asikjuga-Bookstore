<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class identity extends Model
{
    use HasFactory;

    protected $fillable = [
        'identitas_buku'
    ];

    public function books(){
        return $this->hasMany(Books::class, 'book_identity', 'book_id', 'identity_id');
    }
}

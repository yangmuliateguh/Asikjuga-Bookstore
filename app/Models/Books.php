<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'writer',
        'summary',
        'price',
        'photo',
        'jenis_id'
    ];

    public function isbns()
    {
        return $this->hasOne(Isbn::class, 'book_id');
    }

    public function jenisBuku(){
        return $this->belongsTo(JenisBuku::class, 'jenis_id');
    }

    public function identity(){
        return $this->belongsToMany(identity::class, 'book_identity', 'book_id', 'identity_id');
    }
}

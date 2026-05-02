<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Isbn extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_isbn',
        'book_id'
    ];

    public function books()
    {
        return $this->belongsTo(Books::class, 'book_id');
    }
}

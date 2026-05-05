<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_alerte',
        'piece_id',
    ];

    public function piece()
    {
        return $this->belongsTo(Piece::class);
    }
}

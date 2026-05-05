<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'contenue',
        'date_note',
        'mouvement_id',
    ];

    public function mouvement()
    {
        return $this->belongsTo(Mouvement::class);
    }
}

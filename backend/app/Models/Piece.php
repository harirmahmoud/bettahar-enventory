<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Piece extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'nom',
        'quantite',
        'emplacement',
        'seuil_max',
        'seuil_min',
    ];

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    public function alertes()
    {
        return $this->hasMany(Alerte::class);
    }
}

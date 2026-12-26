<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Publication extends Model
{
    protected $fillable = [
        'titre',
        'reference',
        'category',
        'cible',
        'degre',
        'urgence',
        'texte',
        'piece_jointe',
    ];

    protected static function booted(): void
    {
        static::creating(function (Publication $publication) {
            if (empty($publication->reference)) {
                $publication->reference = 'PUB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class);
    }
}
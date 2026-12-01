<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    protected $table = 'materias';

    protected $fillable = [
        'codigo',
        'nombre',
        'creditos',
    ];

    protected $casts = [
        'creditos' => 'integer',
    ];

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }
}